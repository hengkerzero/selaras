<?php

namespace App\Http\Requests\Petugas;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ReviewDocumentsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'decisions' => ['required', 'array', 'min:1'],
            'decisions.*' => ['required', 'in:approved,rejected'],
            'notes' => ['nullable', 'array'],
            'notes.*' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $decisions = (array) $this->input('decisions', []);
                $notes = (array) $this->input('notes', []);

                foreach ($decisions as $docId => $decision) {
                    if ($decision === 'rejected' && trim((string) ($notes[$docId] ?? '')) === '') {
                        $validator->errors()->add("notes.{$docId}", 'Catatan penolakan wajib diisi untuk berkas yang ditolak.');
                    }
                }
            },
        ];
    }
}
