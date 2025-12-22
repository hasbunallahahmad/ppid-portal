<?php
// database/factories/LetterDispositionFactory.php
namespace Database\Factories;

use App\Models\LetterDisposition;
use Illuminate\Database\Eloquent\Factories\Factory;

class LetterDispositionFactory extends Factory
{
    protected $model = LetterDisposition::class;

    public function definition()
    {
        $statuses = ['pending', 'in_progress', 'completed', 'cancelled'];
        $dispositionNotes = [
            'Untuk ditindaklanjuti segera',
            'Untuk dipelajari dan dibuatkan laporan',
            'Untuk diketahui',
            'Untuk diarsipkan setelah diproses',
            'Untuk disebarluaskan ke unit terkait',
            'Untuk dibalas secepatnya',
        ];

        $status = $this->faker->randomElement($statuses);

        return [
            'disposition_note' => $this->faker->randomElement($dispositionNotes),
            'status' => $status,
            'due_date' => $this->faker->dateTimeBetween('now', '+14 days'),
            'completed_at' => $status === 'completed' ? $this->faker->dateTimeBetween('-5 days', 'now') : null,
        ];
    }
}
