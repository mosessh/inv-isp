<?php
// app/Http/Requests/StoreInvoiceRequest.php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
{
    public function authorize(){ return true; }
    public function rules(){
        return [
            'customer_id'    => 'required|exists:customers,id',
            'invoice_number' => 'required|string|max:255|unique:invoices,invoice_number', // unique per DB :contentReference[oaicite:4]{index=4}
            'amount'         => 'required|numeric|min:0',
            'due_date'       => 'required|date',
            'status'         => 'required|string|max:255',
        ];
    }
}
