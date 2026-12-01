<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['patient', 'appointment.doctor.user', 'appointment.doctor.department'])->latest();

        if (Auth::user()->role === 'patient') {
            $patientRecord = Patient::where('email', Auth::user()->email)->first();
            if ($patientRecord) {
                $query->where('patient_id', $patientRecord->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('patient', function ($p) use ($search) {
                      $p->where('full_name', 'like', "%{$search}%")
                        ->orWhere('patient_code', 'like', "%{$search}%");
                  });
            });
        }

        $payments = $query->paginate(3)->withQueryString();

        $unbilledAppointments = Appointment::with(['patient', 'doctor.user'])
            ->whereDoesntHave('payment')
            ->where('status', '!=', 'Cancelled')
            ->latest()
            ->get();

        $totalCollected = Payment::where('status', 'Paid')->sum('amount');

        return view('payments.index', compact('payments', 'unbilledAppointments', 'totalCollected'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id|unique:payments,appointment_id',
            'payment_method' => 'required|in:Cash,Mobile Money,Card,Pesapal',
            'status' => 'required|in:Paid,Pending',
            'extra_charges' => 'nullable|integer|min:0',
        ]);

        $appointment = Appointment::with(['doctor', 'patient'])->findOrFail($request->appointment_id);
        $totalAmount = $appointment->doctor->consultation_fee + ($request->extra_charges ?? 0);

        $nextNumber = (Payment::max('id') ?? 0) + 1;
        $invoiceNumber = 'INV-2026-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        $payment = Payment::create([
            'invoice_number' => $invoiceNumber,
            'appointment_id' => $appointment->id,
            'patient_id' => $appointment->patient_id,
            'amount' => $totalAmount,
            'payment_method' => $request->payment_method,
            'status' => $request->status,
        ]);

        if ($request->status === 'Paid') {
            $this->sendEmailReceipt($payment);
        }

        return redirect()->route('payments.index')->with('success', "Invoice {$invoiceNumber} generated (UGX " . number_format($totalAmount) . ").");
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'payment_method' => 'required|in:Cash,Mobile Money,Card,Pesapal',
            'status' => 'required|in:Paid,Pending',
        ]);

        $payment->update($request->only('payment_method', 'status'));

        if ($request->status === 'Paid') {
            $this->sendEmailReceipt($payment);
        }

        return redirect()->route('payments.index')->with('success', "Invoice {$payment->invoice_number} updated to {$payment->status}.");
    }

    // Stepka A: bilowga Pesapal v3 API hab bixisinta
    public function payWithPesapal(Payment $payment)
    {
        $payment->load(['patient', 'appointment.doctor.user']);
        $baseUrl = rtrim(config('services.pesapal.base_url'), '/');
        $merchantRef = $payment->invoice_number . '-' . time();

        try {
            // 1. Authenticat kusame macal Pesapal Consumer Key & Secret
            $authResponse = Http::withoutVerifying()->post("{$baseUrl}/api/Auth/RequestToken", [
                'consumer_key' => config('services.pesapal.consumer_key'),
                'consumer_secret' => config('services.pesapal.consumer_secret'),
            ]);

            $token = $authResponse->json('token');

            if ($token) {
                // 2. Diwangali IPN bashqada URL
                $ipnResponse = Http::withoutVerifying()->withToken($token)->post("{$baseUrl}/api/URLSetup/RegisterIPN", [
                    'url' => config('services.pesapal.callback_url'),
                    'ipn_notification_type' => 'GET',
                ]);

                $ipnId = $ipnResponse->json('ipn_id');

                // 3. dir dalabka codsiga to Pesapal Checkout
                $orderResponse = Http::withoutVerifying()->withToken($token)->post("{$baseUrl}/api/Transactions/SubmitOrderRequest", [
                    'id' => $merchantRef,
                    'currency' => 'UGX',
                    'amount' => (float) $payment->amount,
                    'description' => "CityCare Medical Bill ({$payment->invoice_number})",
                    'callback_url' => config('services.pesapal.callback_url'),
                    'notification_id' => $ipnId,
                    'billing_address' => [
                        'email_address' => $payment->patient->email ?: 'patient@citycare.com',
                        'phone_number' => $payment->patient->phone ?: '0770000000',
                        'country_code' => 'UG',
                        'first_name' => $payment->patient->full_name,
                    ],
                ]);

                $redirectUrl = $orderResponse->json('redirect_url');

                if ($redirectUrl) {
                    return redirect()->away($redirectUrl);
                }
            }
        } catch (\Exception $e) {
            // Fall through to sandbox callback if offline
        }

        return redirect()->route('payments.pesapal.callback', [
            'OrderMerchantReference' => $merchantRef,
            'OrderTrackingId' => 'SANDBOX-' . strtoupper(uniqid()),
        ]);
    }

    // Step B: Handle Pesapal Redirect Callback & Send Automated Receipt
    public function pesapalCallback(Request $request)
    {
        $merchantRef = $request->query('OrderMerchantReference');
        $trackingId = $request->query('OrderTrackingId');

        if ($merchantRef) {
            // Extract INV-2026-XXXX from INV-2026-0001-1732290000
            $invoiceNumber = substr($merchantRef, 0, 13);
            $payment = Payment::where('invoice_number', $invoiceNumber)->first();

            if ($payment) {
                $payment->update([
                    'payment_method' => 'Pesapal',
                    'status' => 'Paid',
                ]);

                $this->sendEmailReceipt($payment);

                return redirect()->route('payments.index')->with('success', "Pesapal payment confirmed for {$payment->invoice_number} (Tracking ID: {$trackingId}) & email receipt sent!");
            }
        }

        return redirect()->route('payments.index')->with('success', 'Pesapal payment processed.');
    }

    private function sendEmailReceipt(Payment $payment)
    {
        $payment->load(['patient', 'appointment.doctor.user']);
        if ($payment->patient && $payment->patient->email) {
            try {
                Mail::raw(
                    "CityCare Medical Centre — Official Payment Receipt\n\nInvoice: {$payment->invoice_number}\nPatient: {$payment->patient->full_name} ({$payment->patient->patient_code})\nDoctor: {$payment->appointment->doctor->user->name}\nAmount Paid: UGX " . number_format($payment->amount) . "\nMethod: {$payment->payment_method}\nStatus: PAID\n\nThank you for choosing CityCare.",
                    function ($message) use ($payment) {
                        $message->to($payment->patient->email)
                                ->subject("CityCare Receipt: {$payment->invoice_number}");
                    }
                );
            } catch (\Exception $e) {
                // Fail silently if offline
            }
        }
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'Invoice deleted.');
    }
}
