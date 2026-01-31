<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArtaSurveySeeder extends Seeder
{
    public function run()
    {
        DB::table('survey_questions')->insert([
            // CC
            [
                'code' => 'cc1',
                'label' => 'Which of the following best describes your awareness of a CC?',
                'group' => 'CC',
                'sort_order' => 1,
                'options' => json_encode([
                    1 => 'I know what a CC is and saw this office’s CC.',
                    2 => 'I know what a CC is but did NOT see this office’s CC.',
                    3 => 'I learned of CC only when I saw this office’s CC.',
                    4 => 'I do not know what CC is and did not see one in this office.'
                ]),
                'is_active' => 1
            ],  
            [
                'code' => 'cc2',
                'label' => 'If aware of CC (answered 1-3 in CC1), would you say that the CC of this office was...?',
                'group' => 'CC',
                'sort_order' => 2,
                'options' => json_encode([
                    1 => 'Easy to see',
                    2 => 'Somewhat easy to see',
                    3 => 'Difficult to see',    
                    4 => 'Not visible at all',
                    5 => 'N/A'  
                ]),
                'is_active' => 1
            ],
            [
                'code' => 'cc3',
                'label' => 'If aware of CC (answered 1-3 in CC1), how much did the CC help you in your transaction?',
                'group' => 'CC',
                'sort_order' => 3,
                'options' => json_encode([
                    1 => 'Helped very much',
                    2 => 'Somewhat helped',
                    3 => 'Did not help',
                    4 => 'N/A'
                ]),
                'is_active' => 1
            ],
            // SERVICE QUALITY DIMENSIONS (SQD)
            [
                'code' => 'sqd0',
                'label' => 'I am happy with the service that I availed.',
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
                'label' => 'I spent a reasonable amount of time for my transaction.',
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
                'label' => 'The office followed the transaction’s requirements and steps based on the information provided.',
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
                'label' => 'The steps (including payment) I needed to do for my transaction were easy and simple.',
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
                'label' => 'I easily found information about my transaction from the office or its website.',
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
                'label' => 'I paid a reasonable amount of fees for my transaction.',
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
                'label' => 'I feel the office was fair to everyone, or "walang palakasan", during my transaction.',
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
                'label' => 'I was treated courteously by the staff, and (if asked for help) the staff was helpful.',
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
                'label' => 'I got what I needed from the government office, or (if denied) denial of request was sufficiently explained to me.',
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
            ]

        ]);
    }
}
