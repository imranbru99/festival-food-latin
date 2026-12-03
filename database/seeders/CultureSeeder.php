<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A cemetery on 2 November'],
            [
                'title' => 'A cemetery on 2 November',
                'happened_on' => 'The visit',
                'place' => 'Mexico and the Andes',
                'summary' => 'Families sit, eat, and play music at graves. A tourist camera is the thing most likely to be unwelcome.',
                'practice' => 'Ask, or stay at the gate.',
                'source' => 'Visitor ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'The dead are guests'],
            [
                'title' => 'The dead are guests',
                'happened_on' => 'An ofrenda',
                'place' => 'A Mexican house',
                'summary' => 'You do not rearrange the photograph. You do not joke about the skull sugar if the host is not joking.',
                'practice' => 'Bring flowers if you were invited. Come on time.',
                'source' => 'House custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A padrino for each thing'],
            [
                'title' => 'A padrino for each thing',
                'happened_on' => 'The sponsorship',
                'place' => 'Mexico and elsewhere',
                'summary' => 'Godparents sponsor the lasso, the coins, the Bible, or the cake. The list is the couple\'s.',
                'practice' => 'Do not invent a role.',
                'source' => 'Wedding custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Danza, not a show'],
            [
                'title' => 'Danza, not a show',
                'happened_on' => 'A vow',
                'place' => 'Mexico and the Andes',
                'summary' => 'Some dances are promises to a saint or a community. The stage version is a different event.',
                'practice' => 'Say which one you were invited to watch.',
                'source' => 'Dance custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Alebrije and barro negro'],
            [
                'title' => 'Alebrije and barro negro',
                'happened_on' => 'Two workshops',
                'place' => 'Oaxaca and wider Mexico',
                'summary' => 'Painted fantastical animals and black clay are different towns\' work.',
                'practice' => 'Name the town.',
                'source' => 'Craft towns',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Posadas'],
            [
                'title' => 'Posadas',
                'happened_on' => '16–24 December',
                'place' => 'Mexico',
                'summary' => 'Nine nights of the journey to Bethlehem, with a song at the door.',
                'practice' => 'The song is the point. Learn the year\'s verses from the parish.',
                'source' => 'Parish custom',
            ]
        );
    }
}
