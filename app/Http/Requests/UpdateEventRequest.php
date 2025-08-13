<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            //
            'title' => 'required|max:155|min:2',
            
             'description' =>'required',
             'start_time' =>'required',
             'start_date' =>'required',
              'stop_date' =>'required',
              'image' =>'nullable',
              'address' => 'required|max:155|min:2',
              'num_tickets' =>'required',
              'country_id' =>'required',
               
               'city_id' =>'required',
               'tags' => 'required|exists:tags,id',
              
        ];
    }
}
