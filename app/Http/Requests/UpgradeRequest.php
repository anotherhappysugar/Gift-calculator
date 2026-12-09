<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpgradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // akses sudah dijaga middleware 'admin'
    }

    public function rules(): array
    {
        $upgrade = $this->route('upgrade');   // null saat create

        return [
            'name'            => ['required', 'string', 'max:100', Rule::unique('upgrades', 'name')->ignore($upgrade)],
            'min_level'       => ['nullable', 'integer', 'between:1,50'],
            'max_stack'       => ['required', 'integer', 'between:1,10'],
            'prerequisite_id' => ['nullable', 'exists:upgrades,id', Rule::notIn(array_filter([$upgrade?->id]))],
            'prices.casual'   => ['required', 'regex:/^\d+(,\d+)*$/'],
            'prices.standard' => ['required', 'regex:/^\d+(,\d+)*$/'],
            'prices.extreme'  => ['required', 'regex:/^\d+(,\d+)*$/'],
        ];
    }

    public function messages(): array
    {
        return ['prices.*.regex' => 'Format harga harus angka dipisah koma, contoh: 75,150'];
    }

    public function after(): array
    {
        return [function (Validator $v) {
            foreach (['casual', 'standard', 'extreme'] as $d) {
                $count = count(explode(',', (string) $this->input("prices.$d")));
                if ($count !== 1 && $count !== (int) $this->input('max_stack')) {
                    $v->errors()->add("prices.$d", "Isi 1 harga (flat) atau tepat {$this->input('max_stack')} harga dipisah koma.");
                }
            }
        }];
    }
}