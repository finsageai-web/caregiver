<?php

namespace App\Filament\Resources\Shared;

use App\Enums\AssessmentType;
use App\Enums\EnrollmentStatus;
use App\Enums\Permission;
use App\Models\BatchAttendance;
use App\Models\Enrollment;
use App\Services\TrainingService;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;

/** Staff actions on an enrollment, shared by the Enrollments list and the batch page. */
class EnrollmentActions
{
    public static function markPaid(): Action
    {
        return Action::make('markPaid')
            ->label('Mark paid')
            ->icon('heroicon-o-banknotes')
            ->requiresConfirmation()
            ->modalDescription('Use this for fees paid in cash or by bank transfer. Online payments will confirm automatically once the gateway is connected.')
            ->visible(fn (Enrollment $record) => $record->status === EnrollmentStatus::PendingPayment
                && auth()->user()->can(Permission::ManageEnrollments->value))
            ->action(function (Enrollment $record) {
                app(TrainingService::class)->markPaid($record, auth()->user());
                Notification::make()->success()->title('Enrollment activated')->send();
            });
    }

    public static function gradePractical(): Action
    {
        return Action::make('gradePractical')
            ->label('Grade practical')
            ->icon('heroicon-o-clipboard-document-check')
            ->visible(fn (Enrollment $record) => $record->status === EnrollmentStatus::Active
                && $record->course->assessments()->where('type', AssessmentType::Practical)->exists()
                && auth()->user()->can(Permission::GradeAssessments->value))
            ->schema(fn (Enrollment $record) => [
                Select::make('assessment_id')->label('Exam')->required()
                    ->options($record->course->assessments()->where('type', AssessmentType::Practical)->get()
                        ->mapWithKeys(fn ($a) => [$a->id => $a->tr('title', 'en').' (pass '.$a->pass_mark.'%)'])),
                TextInput::make('score')->numeric()->minValue(0)->maxValue(100)->suffix('%')->required(),
                Textarea::make('feedback')->rows(3)->maxLength(1000),
            ])
            ->action(function (Enrollment $record, array $data) {
                $assessment = $record->course->assessments()->findOrFail($data['assessment_id']);
                $attempt = app(TrainingService::class)->gradePractical($record, $assessment, (int) $data['score'], auth()->user(), $data['feedback'] ?? null);
                $record->refresh();
                Notification::make()
                    ->title($attempt->passed ? 'Passed' : 'Not passed')
                    ->body($record->certificate ? 'Certificate '.$record->certificate->code.' issued.' : null)
                    ->color($attempt->passed ? 'success' : 'warning')
                    ->send();
            });
    }

    public static function markAttendance(): Action
    {
        return Action::make('attendance')
            ->label('Attendance')
            ->icon('heroicon-o-hand-raised')
            ->visible(fn (Enrollment $record) => $record->training_batch_id !== null
                && auth()->user()->can(Permission::ManageBatches->value))
            ->schema([
                DatePicker::make('session_date')->default(now())->required(),
                Select::make('present')->options([1 => 'Present', 0 => 'Absent'])->default(1)->required(),
            ])
            ->action(function (Enrollment $record, array $data) {
                BatchAttendance::updateOrCreate(
                    ['training_batch_id' => $record->training_batch_id, 'enrollment_id' => $record->id, 'session_date' => $data['session_date']],
                    ['present' => (bool) $data['present'], 'marked_by' => auth()->id()],
                );
                Notification::make()->success()->title('Attendance saved')->send();
            });
    }
}
