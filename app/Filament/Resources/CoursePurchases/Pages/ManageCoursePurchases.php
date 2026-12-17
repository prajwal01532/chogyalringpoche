<?php

namespace App\Filament\Resources\CoursePurchases\Pages;

use App\Filament\Resources\CoursePurchases\CoursePurchaseResource;
use App\Models\CoursePurchase;
use App\Models\Student;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCoursePurchases extends ManageRecords
{
    protected static string $resource = CoursePurchaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Give a course')
                ->modalHeading('Give a course (no payment)')
                ->using(function (array $data): CoursePurchase {
                    $student = Student::firstOrCreate(['email' => Student::normaliseEmail($data['email'])]);

                    return CoursePurchase::create([
                        'student_id' => $student->id,
                        'course_id' => $data['course_id'],
                        'status' => $data['status'],
                        'paid_at' => now(),
                        // Empty = the course's own access period (or lifetime)
                        'expires_at' => $data['expires_at'] ?? CoursePurchase::expiryFor(\App\Models\Course::findOrFail($data['course_id'])),
                    ]);
                }),
        ];
    }
}
