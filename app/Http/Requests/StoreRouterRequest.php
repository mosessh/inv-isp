<?php
// app/Http/Requests/StoreRouterRequest.php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class StoreRouterRequest extends FormRequest
{
    public function authorize(){ return true; }
    public function rules(){
        return [
            'router_type' => 'required|in:starlink_kit,gateway,msp_kit,customer_kit', // enum in DB :contentReference[oaicite:2]{index=2}
            'kit_number'  => 'nullable|string|max:255',
            'model'       => 'nullable|string|max:255',
            'mac_address' => 'nullable|string|max:255',
            'activation_date' => 'nullable|date',
            'status'      => 'required|in:active,inactive,unknown', // enum in DB :contentReference[oaicite:3]{index=3}
            'location_id' => 'nullable|exists:locations,id',
            'customer_id' => 'nullable|exists:customers,id',
            'region'      => 'nullable|string|max:255',
            'meta'        => 'nullable|array',
        ];
    }
}
