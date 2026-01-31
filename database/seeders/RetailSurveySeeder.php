<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RetailSurveySeeder extends Seeder
{
    public function run()
    {
        DB::table('retail_survey_questions')->insert([

            // --- CC QUESTIONS ---
            [
                'code' => 'cc1',
                'label' => 'I am aware of the store’s policies regarding returns, warranties, and exchanges.',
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
                'label' => 'The store provided clear information on product availability, prices, and promotions.',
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
                'label' => 'I know where to go or who to approach for complaints or feedback.',
                'group' => 'CC',
                'sort_order' => 3,
                'options' => json_encode([
                    1 => 'Very confident',
                    2 => 'Somewhat confident',
                    3 => 'Not confident',
                    4 => 'Not sure at all'
                ]),
                'is_active' => 1
            ],

            // --- SQD QUESTIONS ---
            [
                'code' => 'sqd0',
                'label' => 'I am satisfied with the retail service I received.',
                'group' => 'SQD',
                'sort_order' => 1,
                'options' => json_encode([
                    1 => 'Very Dissatisfied',
                    2 => 'Dissatisfied',
                    3 => 'Neutral',
                    4 => 'Satisfied',
                    5 => 'Very Satisfied',
                    6 => 'N/A'
                ]),
                'is_active' => 1
            ],
            [
                'code' => 'sqd1',
                'label' => 'The time spent during my transaction was reasonable.',
                'group' => 'SQD',
                'sort_order' => 2,
                'options' => json_encode([
                    1 => 'Very Dissatisfied',
                    2 => 'Dissatisfied',
                    3 => 'Neutral',
                    4 => 'Satisfied',
                    5 => 'Very Satisfied',
                    6 => 'N/A'
                ]),
                'is_active' => 1
            ],
            [
                'code' => 'sqd2',
                'label' => 'The staff followed proper transaction steps according to information provided.',
                'group' => 'SQD',
                'sort_order' => 3,
                'options' => json_encode([
                    1 => 'Very Dissatisfied',
                    2 => 'Dissatisfied',
                    3 => 'Neutral',
                    4 => 'Satisfied',
                    5 => 'Very Satisfied',
                    6 => 'N/A'
                ]),
                'is_active' => 1
            ],
            [
                'code' => 'sqd3',
                'label' => 'The steps I needed to follow for my purchase were easy and simple.',
                'group' => 'SQD',
                'sort_order' => 4,
                'options' => json_encode([
                    1 => 'Very Dissatisfied',
                    2 => 'Dissatisfied',
                    3 => 'Neutral',
                    4 => 'Satisfied',
                    5 => 'Very Satisfied',
                    6 => 'N/A'
                ]),
                'is_active' => 1
            ],
            [
                'code' => 'sqd4',
                'label' => 'I was able to easily find product information or assistance when needed.',
                'group' => 'SQD',
                'sort_order' => 5,
                'options' => json_encode([
                    1 => 'Very Dissatisfied',
                    2 => 'Dissatisfied',
                    3 => 'Neutral',
                    4 => 'Satisfied',
                    5 => 'Very Satisfied',
                    6 => 'N/A'
                ]),
                'is_active' => 1
            ],
            [
                'code' => 'sqd5',
                'label' => 'The prices and fees charged were reasonable for the products/services.',
                'group' => 'SQD',
                'sort_order' => 6,
                'options' => json_encode([
                    1 => 'Very Dissatisfied',
                    2 => 'Dissatisfied',
                    3 => 'Neutral',
                    4 => 'Satisfied',
                    5 => 'Very Satisfied',
                    6 => 'N/A'
                ]),
                'is_active' => 1
            ],
            [
                'code' => 'sqd6',
                'label' => 'I feel the retail staff treated all customers fairly.',
                'group' => 'SQD',
                'sort_order' => 7,
                'options' => json_encode([
                    1 => 'Very Dissatisfied',
                    2 => 'Dissatisfied',
                    3 => 'Neutral',
                    4 => 'Satisfied',
                    5 => 'Very Satisfied',
                    6 => 'N/A'
                ]),
                'is_active' => 1
            ],
            [
                'code' => 'sqd7',
                'label' => 'I was treated courteously by the staff and they were helpful when I asked.',
                'group' => 'SQD',
                'sort_order' => 8,
                'options' => json_encode([
                    1 => 'Very Dissatisfied',
                    2 => 'Dissatisfied',
                    3 => 'Neutral',
                    4 => 'Satisfied',
                    5 => 'Very Satisfied',
                    6 => 'N/A'
                ]),
                'is_active' => 1
            ],
            [
                'code' => 'sqd8',
                'label' => 'The store premises were clean, organized, and safe.',
                'group' => 'SQD',
                'sort_order' => 9,
                'options' => json_encode([
                    1 => 'Very Dissatisfied',
                    2 => 'Dissatisfied',
                    3 => 'Neutral',
                    4 => 'Satisfied',
                    5 => 'Very Satisfied',
                    6 => 'N/A'
                ]),
                'is_active' => 1
            ],

        ]);
    }
}
