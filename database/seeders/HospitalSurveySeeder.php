<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HospitalSurveySeeder extends Seeder
{
    public function run()
    {
        DB::table('hospital_survey_questions')->insert([
            // --- CC QUESTIONS ---
            [
                'code' => 'cc1',
                'label' => 'Are you aware of your rights as a patient in this hospital?',
                'group' => 'CC',
                'sort_order' => 1,
                'options' => json_encode([
                    1 => 'Yes, fully aware',
                    2 => 'Somewhat aware',
                    3 => 'Heard of it only recently',
                    4 => 'Not aware at all'
                ]),
                'is_active' => 1
            ],
            [
                'code' => 'cc2',
                'label' => 'How clear were the patient rights posters or signage in the hospital?',
                'group' => 'CC',
                'sort_order' => 2,
                'options' => json_encode([
                    1 => 'Very clear',
                    2 => 'Somewhat clear',
                    3 => 'Not clear',
                    4 => 'Did not notice'
                ]),
                'is_active' => 1
            ],
            [
                'code' => 'cc3',
                'label' => 'How helpful was the hospital staff in explaining your rights?',
                'group' => 'CC',
                'sort_order' => 3,
                'options' => json_encode([
                    1 => 'Very helpful',
                    2 => 'Somewhat helpful',
                    3 => 'Not helpful',
                    4 => 'N/A'
                ]),
                'is_active' => 1
            ],

            // --- SQD QUESTIONS ---
            [
                'code' => 'sqd0',
                'label' => 'I am happy with the medical service I received.',
                'group' => 'SQD',
                'sort_order' => 1,
                'options' => json_encode([
                    1 => 'Strongly Disagree',
                    2 => 'Disagree',
                    3 => 'Neutral',
                    4 => 'Agree',
                    5 => 'Strongly Agree',
                    6 => 'N/A'
                ]),
                'is_active' => 1
            ],
            [
                'code' => 'sqd1',
                'label' => 'I spent a reasonable amount of time for my consultation or procedure.',
                'group' => 'SQD',
                'sort_order' => 2,
                'options' => json_encode([
                    1 => 'Strongly Disagree',
                    2 => 'Disagree',
                    3 => 'Neutral',
                    4 => 'Agree',
                    5 => 'Strongly Agree',
                    6 => 'N/A'
                ]),
                'is_active' => 1
            ],
            [
                'code' => 'sqd2',
                'label' => "The hospital followed proper procedures and protocols for my treatment.",
                'group' => 'SQD',
                'sort_order' => 3,
                'options' => json_encode([
                    1 => 'Strongly Disagree',
                    2 => 'Disagree',
                    3 => 'Neutral',
                    4 => 'Agree',
                    5 => 'Strongly Agree',
                    6 => 'N/A'
                ]),
                'is_active' => 1
            ],
            [
                'code' => 'sqd3',
                'label' => 'The steps I needed to do (including payment and paperwork) were easy and simple.',
                'group' => 'SQD',
                'sort_order' => 4,
                'options' => json_encode([
                    1 => 'Strongly Disagree',
                    2 => 'Disagree',
                    3 => 'Neutral',
                    4 => 'Agree',
                    5 => 'Strongly Agree',
                    6 => 'N/A'
                ]),
                'is_active' => 1
            ],
            [
                'code' => 'sqd4',
                'label' => 'I easily found information about my treatment or hospital services.',
                'group' => 'SQD',
                'sort_order' => 5,
                'options' => json_encode([
                    1 => 'Strongly Disagree',
                    2 => 'Disagree',
                    3 => 'Neutral',
                    4 => 'Agree',
                    5 => 'Strongly Agree',
                    6 => 'N/A'
                ]),
                'is_active' => 1
            ],
            [
                'code' => 'sqd5',
                'label' => 'I paid reasonable fees for my consultation, tests, or procedures.',
                'group' => 'SQD',
                'sort_order' => 6,
                'options' => json_encode([
                    1 => 'Strongly Disagree',
                    2 => 'Disagree',
                    3 => 'Neutral',
                    4 => 'Agree',
                    5 => 'Strongly Agree',
                    6 => 'N/A'
                ]),
                'is_active' => 1
            ],
            [
                'code' => 'sqd6',
                'label' => 'I feel the hospital staff and administration were fair to all patients.',
                'group' => 'SQD',
                'sort_order' => 7,
                'options' => json_encode([
                    1 => 'Strongly Disagree',
                    2 => 'Disagree',
                    3 => 'Neutral',
                    4 => 'Agree',
                    5 => 'Strongly Agree',
                    6 => 'N/A'
                ]),
                'is_active' => 1
            ],
            [
                'code' => 'sqd7',
                'label' => 'I was treated courteously by the staff and, if asked, the staff was helpful.',
                'group' => 'SQD',
                'sort_order' => 8,
                'options' => json_encode([
                    1 => 'Strongly Disagree',
                    2 => 'Disagree',
                    3 => 'Neutral',
                    4 => 'Agree',
                    5 => 'Strongly Agree',
                    6 => 'N/A'
                ]),
                'is_active' => 1
            ],
            [
                'code' => 'sqd8',
                'label' => 'The hospital environment and facilities were clean, comfortable, and safe.',
                'group' => 'SQD',
                'sort_order' => 9,
                'options' => json_encode([
                    1 => 'Strongly Disagree',
                    2 => 'Disagree',
                    3 => 'Neutral',
                    4 => 'Agree',
                    5 => 'Strongly Agree',
                    6 => 'N/A'
                ]),
                'is_active' => 1
            ],

        ]);
    }
}
