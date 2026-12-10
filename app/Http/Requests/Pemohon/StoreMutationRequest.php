<?php

namespace App\Http\Requests\Pemohon;

use App\Contracts\EriPolriServiceInterface;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreMutationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $kuitansiRules = $this->input('mutation_type') === 'balik_nama'
            ? ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048']
            : ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'];

        return [
            'mutation_type' => ['required', 'in:pindah_domisili,balik_nama'],
            'plate_number' => ['required', 'string', 'max:15'],
            'vehicle_category' => ['required', 'in:roda_2_3,roda_4_plus'],
            'brand_model' => ['required', 'string', 'max:120'],
            'manufacture_year' => ['required', 'integer', 'min:1950', 'max:'.((int) date('Y') + 1)],
            'color' => ['required', 'string', 'max:50'],
            'chassis_no' => ['required', 'string', 'max:50'],
            'engine_no' => ['required', 'string', 'max:50'],
            'registered_owner_name' => ['required', 'string', 'max:120'],
            'origin_office_id' => ['required', 'exists:samsat_offices,id'],
            'helper_office_id' => ['required', 'exists:samsat_offices,id'],
            'dest_office_id' => ['required', 'exists:samsat_offices,id', 'different:origin_office_id'],
            'ktp' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'stnk' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'bpkb' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'kuitansi' => $kuitansiRules,
        ];
    }

    public function messages(): array
    {
        return [
            'dest_office_id.different' => 'Samsat Asal dan Samsat Tujuan harus berbeda.',
        ];
    }

    public function after(EriPolriServiceInterface $eriPolri): array
    {
        return [
            function (Validator $validator) use ($eriPolri): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $duplicate = $eriPolri->checkActiveDuplicate(
                    (string) $this->input('plate_number'),
                    (string) $this->input('chassis_no'),
                );

                if ($duplicate !== null) {
                    if ($this->hasSession()) {
                        $this->session()->flash('duplicate_mutation', [
                            'tracking_code' => $duplicate->tracking_code,
                            'is_owner' => (int) $duplicate->user_id === (int) $this->user()?->id,
                        ]);
                    }

                    $validator->errors()->add(
                        'plate_number',
                        "Kendaraan ini masih memiliki proses mutasi aktif dengan kode {$duplicate->tracking_code}."
                    );
                }
            },
        ];
    }
}
