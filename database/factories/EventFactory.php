<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    public function definition(): array
    {
        $isRecurring = fake()->boolean(40);

        // Generate start date within the last year
        $startDate = fake()->dateTimeBetween('-1 year', 'now');

        // Generate end date after start date
        $endDate = fake()->optional(0.7)->dateTimeBetween(
            $startDate,
            (clone $startDate)->modify('+1 month')
        );

        return [
            'event_name' => fake()->sentence(3),

            'start_date' => $startDate->format('Y-m-d'),

            'end_date' => $endDate
                ? $endDate->format('Y-m-d')
                : null,

            'is_recurring' => $isRecurring,

            'recurring_type' => $isRecurring
                ? fake()->randomElement([
                    'Daily',
                    'Weekly',
                    'Monthly',
                ])
                : null,

            'recurring_weekdays' => $isRecurring
                ? fake()->randomElements(
                    [
                        'Mon',
                        'Tue',
                        'Wed',
                        'Thu',
                        'Fri',
                        'Sat',
                        'Sun',
                    ],
                    2
                )
                : null,
        ];
    }
}
