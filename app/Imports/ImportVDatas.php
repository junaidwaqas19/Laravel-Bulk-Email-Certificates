<?php
namespace App\Imports;

use App\Models\ImportData;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Str;


class ImportVDatas implements ToModel, WithHeadingRow
{
    public function __construct($eventName)
    {
        $this->eventName = $eventName;
    }
    public function model(array $row)
    {

        $certificateStatus = 'Pending';

            // Generate a sequential number between 1 and 9999 with leading zeros
        $sequentialNumber = sprintf('%04d', mt_rand(1, 9999));

        // Combine the user's name and the sequential number
        $userName = $row['name'];
        $userUniqueId = $userName.'_'.$sequentialNumber;

        // Create a slug from the combined string
        $userSlug = Str::slug($userUniqueId);



        return new ImportData([
            'name' => $userName,
            'user_id' =>  $userSlug,
            'email' => $row['email'],
            'event_detail_id' => $this->eventName,
            'certificate_status' => $certificateStatus,
        ]);
    }
}
