<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            ['Database System','Elmasri','IT',2020,5],
            ['Clean Code','Robert C. Martin','IT',2010,3],
            ['The Pragmatic Programmer','Andrew Hunt','IT',2019,4],
            ['Introduction to Algorithms','CLRS','IT',2022,2],
            ['Design Patterns','GoF','IT',2005,2],
        ];
        foreach($samples as [$title,$author,$cat,$year,$copies]){
            Book::create([
                'title'=>$title,
                'author'=>$author,
                'category'=>$cat,
                'year_published'=>$year,
                'total_copies'=>$copies,
                'available_copies'=>$copies,
                'status'=>'available',
                'language'=>'en',
            ]);
        }
    }
}
