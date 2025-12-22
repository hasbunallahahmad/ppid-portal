<?php
// database/factories/LetterFactory.php
namespace Database\Factories;

use App\Models\Letter;
use Illuminate\Database\Eloquent\Factories\Factory;

class LetterFactory extends Factory
{
    protected $model = Letter::class;

    public function definition()
    {
        $letterTypes = ['incoming', 'outgoing'];
        $priorities = ['low', 'medium', 'high', 'urgent'];
        $statuses = ['draft', 'registered', 'processing', 'completed', 'archived'];

        $letterType = $this->faker->randomElement($letterTypes);

        return [
            'letter_number' => $letterType === 'incoming'
                ? 'SM/' . $this->faker->unique()->numberBetween(100, 999) . '/PPID/XII/2024'
                : 'SK/' . $this->faker->unique()->numberBetween(100, 999) . '/PPID/XII/2024',
            'letter_type' => $letterType,
            'subject' => $this->faker->sentence(6),
            'sender' => $letterType === 'incoming'
                ? $this->faker->company . ' ' . $this->faker->city
                : 'Dinas Perpustakaan dan Kearsipan Kota Semarang',
            'recipient' => $letterType === 'incoming'
                ? 'Kepala Dinas Perpustakaan dan Kearsipan'
                : $this->faker->company . ' ' . $this->faker->city,
            'letter_date' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'received_date' => $letterType === 'incoming'
                ? $this->faker->dateTimeBetween('-25 days', 'now')
                : null,
            'priority' => $this->faker->randomElement($priorities),
            'status' => $this->faker->randomElement($statuses),
            'file_path' => $this->faker->optional(0.8)->filePath(),
            'notes' => $this->faker->optional(0.7)->paragraph(),
        ];
    }
}
