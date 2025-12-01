<?php

namespace App\Imports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithChunkReading; 
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Hash;


class UsersImport implements ToModel,  WithHeadingRow, WithValidation,WithChunkReading, ShouldQueue
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {   
        return new User([
            'name'     => $row['name'] ?? 'n/a',
            'email'    => $row['email'] ?? 'n/a', 
            'password' => Hash::make($row['password']) ?? 'n/a',
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => 'required',
            'password' => 'required|min:5',
            'email' => 'required|email|unique:users'
        ];
    }

    public function chunkSize(): int
    {
        return 50;
    }
}
