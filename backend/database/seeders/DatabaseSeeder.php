<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Student::insert([
            // --- ៦០ នាក់បន្ថែម ---
            ['name' => 'ព្រាប សុវណ្ណ', 'reg_num' => 'U001AA', 'grade' => '9', 'gender' => 'ប្រុស', 'age' => 14, 'owner_name' => 'ព្រាប សុខ', 'owner_job' => 'គ្រូបង្រៀន', 'income' => '$1,200', 'avatar' => 'https://i.pravatar.cc/150?img=22'],
            ['name' => 'ហេង សុជាតា', 'reg_num' => 'U002BB', 'grade' => '12', 'gender' => 'ស្រី', 'age' => 17, 'owner_name' => 'ហេង ចម្រើន', 'owner_job' => 'អាជីវករ', 'income' => '$3,500', 'avatar' => 'https://i.pravatar.cc/150?img=23'],
            ['name' => 'គង់ បូរី', 'reg_num' => 'U003CC', 'grade' => '5', 'gender' => 'ប្រុស', 'age' => 10, 'owner_name' => 'គង់ ពិសិដ្ឋ', 'owner_job' => 'ជាងសំណង់', 'income' => '$700', 'avatar' => 'https://i.pravatar.cc/150?img=24'],
            ['name' => 'ឌី កានីកា', 'reg_num' => 'U004DD', 'grade' => '10', 'gender' => 'ស្រី', 'age' => 15, 'owner_name' => 'ឌី សុខា', 'owner_job' => 'អ្នកលក់ដូរ', 'income' => '$900', 'avatar' => 'https://i.pravatar.cc/150?img=25'],
            ['name' => 'សាន មករា', 'reg_num' => 'U005EE', 'grade' => '2', 'gender' => 'ប្រុស', 'age' => 7, 'owner_name' => 'សាន សំណាង', 'owner_job' => 'បុគ្គលិកក្រុមហ៊ុន', 'income' => '$850', 'avatar' => 'https://i.pravatar.cc/150?img=26'],
            
            ['name' => 'ឈិត សុផានី', 'reg_num' => 'U006FF', 'grade' => '7', 'gender' => 'ស្រី', 'age' => 12, 'owner_name' => 'ឈិត ដារ៉ា', 'owner_job' => 'មន្ត្រីរាជការ', 'income' => '$1,000', 'avatar' => 'https://i.pravatar.cc/150?img=27'],
            ['name' => 'សំ វិសាល', 'reg_num' => 'U007GG', 'grade' => '11', 'gender' => 'ប្រុស', 'age' => 16, 'owner_name' => 'សំ វុទ្ធី', 'owner_job' => 'ជាងជួសជុលរថយន្ត', 'income' => '$1,500', 'avatar' => 'https://i.pravatar.cc/150?img=28'],
            ['name' => 'លុយ រស្មី', 'reg_num' => 'U008HH', 'grade' => '4', 'gender' => 'ស្រី', 'age' => 9, 'owner_name' => 'លុយ សុខុន', 'owner_job' => 'កសិករ', 'income' => '$400', 'avatar' => 'https://i.pravatar.cc/150?img=29'],
            ['name' => 'ពៅ សីហា', 'reg_num' => 'U009II', 'grade' => '8', 'gender' => 'ប្រុស', 'age' => 13, 'owner_name' => 'ពៅ វណ្ណា', 'owner_job' => 'អ្នកបើកបរ', 'income' => '$650', 'avatar' => 'https://i.pravatar.cc/150?img=30'],
            ['name' => 'រ័ត្ន ម៉ាលី', 'reg_num' => 'U010JJ', 'grade' => '6', 'gender' => 'ស្រី', 'age' => 11, 'owner_name' => 'រ័ត្ន សុភាព', 'owner_job' => 'ជាងកាត់ដេរ', 'income' => '$450', 'avatar' => 'https://i.pravatar.cc/150?img=31'],

            ['name' => 'ថន សុវណ្ណរាជ', 'reg_num' => 'U011KK', 'grade' => '1', 'gender' => 'ប្រុស', 'age' => 6, 'owner_name' => 'ថន បញ្ញា', 'owner_job' => 'មន្ត្រីប៉ូលីស', 'income' => '$950', 'avatar' => 'https://i.pravatar.cc/150?img=32'],
            ['name' => 'សោម ធីតា', 'reg_num' => 'U012LL', 'grade' => '12', 'gender' => 'ស្រី', 'age' => 17, 'owner_name' => 'សោម វិចិត្រ', 'owner_job' => 'ប្រធានក្រុមហ៊ុន', 'income' => '$4,000', 'avatar' => 'https://i.pravatar.cc/150?img=33'],
            ['name' => 'នួន ឧសភា', 'reg_num' => 'U013MM', 'grade' => '9', 'gender' => 'ប្រុស', 'age' => 14, 'owner_name' => 'នួន សិរី', 'owner_job' => 'គ្រូពេទ្យ', 'income' => '$2,200', 'avatar' => 'https://i.pravatar.cc/150?img=34'],
            ['name' => 'អ៊ូច ចាន់ធី', 'reg_num' => 'U014NN', 'grade' => '3', 'gender' => 'ស្រី', 'age' => 8, 'owner_name' => 'អ៊ូច សំអាត', 'owner_job' => 'មេផ្ទះ', 'income' => '$300', 'avatar' => 'https://i.pravatar.cc/150?img=35'],
            ['name' => 'ឯក សុវណ្ណ', 'reg_num' => 'U015OO', 'grade' => '10', 'gender' => 'ប្រុស', 'age' => 15, 'owner_name' => 'ឯក សំណព្វ', 'owner_job' => 'ជាងអគ្គិសនី', 'income' => '$800', 'avatar' => 'https://i.pravatar.cc/150?img=36'],

            ['name' => 'អ៊ុក បូផា', 'reg_num' => 'U016PP', 'grade' => '7', 'gender' => 'ស្រី', 'age' => 12, 'owner_name' => 'អ៊ុក សុផាត', 'owner_job' => 'អ្នកកាត់សក់', 'income' => '$500', 'avatar' => 'https://i.pravatar.cc/150?img=37'],
            ['name' => 'អៀម រិទ្ធី', 'reg_num' => 'U017QQ', 'grade' => '11', 'gender' => 'ប្រុស', 'age' => 16, 'owner_name' => 'អៀម សុវណ្ណរិទ្ធ', 'owner_job' => 'គណនេយ្យករ', 'income' => '$1,400', 'avatar' => 'https://i.pravatar.cc/150?img=38'],
            ['name' => 'យន់ កញ្ញា', 'reg_num' => 'U018RR', 'grade' => '5', 'gender' => 'ស្រី', 'age' => 10, 'owner_name' => 'យន់ ដានី', 'owner_job' => 'អ្នកអនាម័យ', 'income' => '$350', 'avatar' => 'https://i.pravatar.cc/150?img=39'],
            ['name' => 'សេង ភារៈ', 'reg_num' => 'U019SS', 'grade' => '8', 'gender' => 'ប្រុស', 'age' => 13, 'owner_name' => 'សេង វីរៈ', 'owner_job' => 'អ្នក IT', 'income' => '$1,800', 'avatar' => 'https://i.pravatar.cc/150?img=40'],
            ['name' => 'ម៉ែន ស្រីល័ក្ខ', 'reg_num' => 'U020TT', 'grade' => '2', 'gender' => 'ស្រី', 'age' => 7, 'owner_name' => 'ម៉ែន សុផល', 'owner_job' => 'អាជីវករ', 'income' => '$2,500', 'avatar' => 'https://i.pravatar.cc/150?img=41'],

            ['name' => 'វ៉ាន់ តារារិទ្ធ', 'reg_num' => 'U021UU', 'grade' => '12', 'gender' => 'ប្រុស', 'age' => 17, 'owner_name' => 'វ៉ាន់ សុខុន', 'owner_job' => 'មន្ត្រីទូត', 'income' => '$3,000', 'avatar' => 'https://i.pravatar.cc/150?img=42'],
            ['name' => 'ប៊ុន លីហ្សា', 'reg_num' => 'U022VV', 'grade' => '6', 'gender' => 'ស្រី', 'age' => 11, 'owner_name' => 'ប៊ុន សុផាន', 'owner_job' => 'ជាងផាត់មុខ', 'income' => '$900', 'avatar' => 'https://i.pravatar.cc/150?img=43'],
            ['name' => 'ទូច វិច្ឆិកា', 'reg_num' => 'U023WW', 'grade' => '9', 'gender' => 'ប្រុស', 'age' => 14, 'owner_name' => 'ទូច វណ្ណដា', 'owner_job' => 'សន្តិសុខ', 'income' => '$400', 'avatar' => 'https://i.pravatar.cc/150?img=44'],
            ['name' => 'លន់ សុខម៉ាក់', 'reg_num' => 'U024XX', 'grade' => '4', 'gender' => 'ស្រី', 'age' => 9, 'owner_name' => 'លន់ ម៉ាណេត', 'owner_job' => 'គ្រូបង្រៀន', 'income' => '$1,100', 'avatar' => 'https://i.pravatar.cc/150?img=45'],
            ['name' => 'ញាណ សិទ្ធិ', 'reg_num' => 'U025YY', 'grade' => '10', 'gender' => 'ប្រុស', 'age' => 15, 'owner_name' => 'ញាណ តុលា', 'owner_job' => 'អ្នករចនាប្លង់', 'income' => '$1,600', 'avatar' => 'https://i.pravatar.cc/150?img=46'],

            ['name' => 'ខឹម ស្រីនីត', 'reg_num' => 'U026ZZ', 'grade' => '1', 'gender' => 'ស្រី', 'age' => 6, 'owner_name' => 'ខឹម សុខេន', 'owner_job' => 'អ្នកលក់ដូរ', 'income' => '$750', 'avatar' => 'https://i.pravatar.cc/150?img=47'],
            ['name' => 'ផុន ចំរើន', 'reg_num' => 'U027AB', 'grade' => '11', 'gender' => 'ប្រុស', 'age' => 16, 'owner_name' => 'ផុន វីរៈ', 'owner_job' => 'វិស្វករ', 'income' => '$2,800', 'avatar' => 'https://i.pravatar.cc/150?img=48'],
            ['name' => 'ម៉ក់ និមល', 'reg_num' => 'U028BC', 'grade' => '8', 'gender' => 'ស្រី', 'age' => 13, 'owner_name' => 'ម៉ក់ ស៊ីណាត', 'owner_job' => 'ពេទ្យធ្មេញ', 'income' => '$3,200', 'avatar' => 'https://i.pravatar.cc/150?img=49'],
            ['name' => 'ជាម បូរិន', 'reg_num' => 'U029CD', 'grade' => '5', 'gender' => 'ប្រុស', 'age' => 10, 'owner_name' => 'ជាម វុទ្ធី', 'owner_job' => 'មន្ត្រីកសិកម្ម', 'income' => '$1,000', 'avatar' => 'https://i.pravatar.cc/150?img=50'],
            ['name' => 'រស់ សុគន្ធា', 'reg_num' => 'U030DE', 'grade' => '3', 'gender' => 'ស្រី', 'age' => 8, 'owner_name' => 'រស់ សុភ័ក្ត្រ', 'owner_job' => 'ជាងកាត់ដេរ', 'income' => '$450', 'avatar' => 'https://i.pravatar.cc/150?img=51'],

            ['name' => 'នី ដារ៉ា', 'reg_num' => 'U031EF', 'grade' => '12', 'gender' => 'ប្រុស', 'age' => 17, 'owner_name' => 'នី សុវណ្ណ', 'owner_job' => 'អ្នកគ្រប់គ្រងភោជនីយដ្ឋាន', 'income' => '$1,800', 'avatar' => 'https://i.pravatar.cc/150?img=52'],
            ['name' => 'ថៃ ស្រីរ័ត្ន', 'reg_num' => 'U032FG', 'grade' => '7', 'gender' => 'ស្រី', 'age' => 12, 'owner_name' => 'ថៃ ចន្ធី', 'owner_job' => 'មន្ត្រីរាជការ', 'income' => '$900', 'avatar' => 'https://i.pravatar.cc/150?img=53'],
            ['name' => 'ឃុន សំណាង', 'reg_num' => 'U033GH', 'grade' => '10', 'gender' => 'ប្រុស', 'age' => 15, 'owner_name' => 'ឃុន សុខា', 'owner_job' => 'ជាងម៉ាស៊ីនត្រជាក់', 'income' => '$850', 'avatar' => 'https://i.pravatar.cc/150?img=54'],
            ['name' => 'យាន លក្ខិណា', 'reg_num' => 'U034HI', 'grade' => '4', 'gender' => 'ស្រី', 'age' => 9, 'owner_name' => 'យាន ម៉ាលីស', 'owner_job' => 'អ្នកបកប្រែ', 'income' => '$1,500', 'avatar' => 'https://i.pravatar.cc/150?img=55'],
            ['name' => 'ឈួន បញ្ញា', 'reg_num' => 'U035IJ', 'grade' => '9', 'gender' => 'ប្រុស', 'age' => 14, 'owner_name' => 'ឈួន ដារិទ្ធ', 'owner_job' => 'អ្នកបើកបរឡានក្រុង', 'income' => '$700', 'avatar' => 'https://i.pravatar.cc/150?img=56'],

            ['name' => 'ទី ចាន់ណា', 'reg_num' => 'U036JK', 'grade' => '2', 'gender' => 'ស្រី', 'age' => 7, 'owner_name' => 'ទី សុភ័ក្រ', 'owner_job' => 'អាជីវករ', 'income' => '$2,000', 'avatar' => 'https://i.pravatar.cc/150?img=57'],
            ['name' => 'ផាន់ វីរៈ', 'reg_num' => 'U037KL', 'grade' => '11', 'gender' => 'ប្រុស', 'age' => 16, 'owner_name' => 'ផាន់ សុខុម', 'owner_job' => 'មន្ត្រីឥណទាន', 'income' => '$1,100', 'avatar' => 'https://i.pravatar.cc/150?img=58'],
            ['name' => 'ពិន ម៉ារី', 'reg_num' => 'U038LM', 'grade' => '6', 'gender' => 'ស្រី', 'age' => 11, 'owner_name' => 'ពិន សុភាព', 'owner_job' => 'ជាងដុតនំ', 'income' => '$600', 'avatar' => 'https://i.pravatar.cc/150?img=59'],
            ['name' => 'មួង ឧត្តម', 'reg_num' => 'U039MN', 'grade' => '1', 'gender' => 'ប្រុស', 'age' => 6, 'owner_name' => 'មួង ពិសិដ្ឋ', 'owner_job' => 'សន្តិសុខ', 'income' => '$350', 'avatar' => 'https://i.pravatar.cc/150?img=60'],
            ['name' => 'អោប ស្រីនិច', 'reg_num' => 'U040NO', 'grade' => '8', 'gender' => 'ស្រី', 'age' => 13, 'owner_name' => 'អោប ចន្ធូ', 'owner_job' => 'គ្រូបង្រៀន', 'income' => '$1,300', 'avatar' => 'https://i.pravatar.cc/150?img=61'],

            ['name' => 'បិុន តុលា', 'reg_num' => 'U041OP', 'grade' => '12', 'gender' => 'ប្រុស', 'age' => 17, 'owner_name' => 'បិុន វណ្ណា', 'owner_job' => 'អ្នករត់ម៉ូតូឌុប', 'income' => '$400', 'avatar' => 'https://i.pravatar.cc/150?img=62'],
            ['name' => 'វ៉ា ស៊ីវម៉ី', 'reg_num' => 'U042PQ', 'grade' => '5', 'gender' => 'ស្រី', 'age' => 10, 'owner_name' => 'វ៉ា ម៉េង', 'owner_job' => 'អាជីវករ', 'income' => '$5,000', 'avatar' => 'https://i.pravatar.cc/150?img=63'],
            ['name' => 'អ៊ុយ សីហា', 'reg_num' => 'U043QR', 'grade' => '10', 'gender' => 'ប្រុស', 'age' => 15, 'owner_name' => 'អ៊ុយ សំណាង', 'owner_job' => 'ជាងឈើ', 'income' => '$750', 'avatar' => 'https://i.pravatar.cc/150?img=64'],
            ['name' => 'ណុប កល្យាណ', 'reg_num' => 'U044RS', 'grade' => '3', 'gender' => 'ស្រី', 'age' => 8, 'owner_name' => 'ណុប ស្រីមុំ', 'owner_job' => 'បុគ្គលិកក្រុមហ៊ុន', 'income' => '$650', 'avatar' => 'https://i.pravatar.cc/150?img=65'],
            ['name' => 'ត្រឹង វិសាល', 'reg_num' => 'U045ST', 'grade' => '7', 'gender' => 'ប្រុស', 'age' => 12, 'owner_name' => 'ត្រឹង វុទ្ធី', 'owner_job' => 'បុគ្គលិកអាកាសចរណ៍', 'income' => '$2,500', 'avatar' => 'https://i.pravatar.cc/150?img=66'],

            ['name' => 'រុន សុជាតា', 'reg_num' => 'U046TU', 'grade' => '11', 'gender' => 'ស្រី', 'age' => 16, 'owner_name' => 'រុន ដាវី', 'owner_job' => 'ជាងកាត់សក់', 'income' => '$500', 'avatar' => 'https://i.pravatar.cc/150?img=67'],
            ['name' => 'លៀប ភារៈ', 'reg_num' => 'U047UV', 'grade' => '4', 'gender' => 'ប្រុស', 'age' => 9, 'owner_name' => 'លៀប សុខ', 'owner_job' => 'កសិករ', 'income' => '$450', 'avatar' => 'https://i.pravatar.cc/150?img=68'],
            ['name' => 'ហ៊ាង លីហ្សា', 'reg_num' => 'U048VW', 'grade' => '9', 'gender' => 'ស្រី', 'age' => 14, 'owner_name' => 'ហ៊ាង ចាន់ណា', 'owner_job' => 'អ្នកអនាម័យ', 'income' => '$300', 'avatar' => 'https://i.pravatar.cc/150?img=69'],
            ['name' => 'ឡាយ ចំរើន', 'reg_num' => 'U049WX', 'grade' => '6', 'gender' => 'ប្រុស', 'age' => 11, 'owner_name' => 'ឡាយ វីរៈ', 'owner_job' => 'គ្រូពេទ្យ', 'income' => '$3,000', 'avatar' => 'https://i.pravatar.cc/150?img=70'],
            ['name' => 'អ៊ុំ ម៉ាលី', 'reg_num' => 'U050XY', 'grade' => '1', 'gender' => 'ស្រី', 'age' => 6, 'owner_name' => 'អ៊ុំ សុភាព', 'owner_job' => 'មេផ្ទះ', 'income' => '$250', 'avatar' => 'https://i.pravatar.cc/150?img=10'],

            ['name' => 'ស៊ា ដារ៉ា', 'reg_num' => 'U051YZ', 'grade' => '12', 'gender' => 'ប្រុស', 'age' => 17, 'owner_name' => 'ស៊ា សុវណ្ណ', 'owner_job' => 'វិស្វករ', 'income' => '$2,400', 'avatar' => 'https://i.pravatar.cc/150?img=11'],
            ['name' => 'ប៉ោ ធីតា', 'reg_num' => 'U052ZA', 'grade' => '8', 'gender' => 'ស្រី', 'age' => 13, 'owner_name' => 'ប៉ោ គឹមស្រ៊ុន', 'owner_job' => 'អាជីវករ', 'income' => '$3,800', 'avatar' => 'https://i.pravatar.cc/150?img=12'],
            ['name' => 'ជួន បញ្ញា', 'reg_num' => 'U053AB', 'grade' => '2', 'gender' => 'ប្រុស', 'age' => 7, 'owner_name' => 'ជួន វុទ្ធី', 'owner_job' => 'ជាងភ្លើង', 'income' => '$750', 'avatar' => 'https://i.pravatar.cc/150?img=13'],
            ['name' => 'ឃាន ស្រីម៉ុច', 'reg_num' => 'U054BC', 'grade' => '10', 'gender' => 'ស្រី', 'age' => 15, 'owner_name' => 'ឃាន សំអាត', 'owner_job' => 'អ្នកលក់ដូរ', 'income' => '$650', 'avatar' => 'https://i.pravatar.cc/150?img=14'],
            ['name' => 'ថោង សំណាង', 'reg_num' => 'U055CD', 'grade' => '5', 'gender' => 'ប្រុស', 'age' => 10, 'owner_name' => 'ថោង ពិសិដ្ឋ', 'owner_job' => 'មន្ត្រីរាជការ', 'income' => '$1,000', 'avatar' => 'https://i.pravatar.cc/150?img=15'],

            ['name' => 'រ៉ា ស៊ីវម៉ី', 'reg_num' => 'U056DE', 'grade' => '11', 'gender' => 'ស្រី', 'age' => 16, 'owner_name' => 'រ៉ា សុផានី', 'owner_job' => 'បុគ្គលិកធនាគារ', 'income' => '$1,300', 'avatar' => 'https://i.pravatar.cc/150?img=16'],
            ['name' => 'គីម សុវណ្ណរាជ', 'reg_num' => 'U057EF', 'grade' => '3', 'gender' => 'ប្រុស', 'age' => 8, 'owner_name' => 'គីម តុលា', 'owner_job' => 'ជាងជួសជុលម៉ាស៊ីន', 'income' => '$900', 'avatar' => 'https://i.pravatar.cc/150?img=17'],
            ['name' => 'ស៊ុយ កញ្ញា', 'reg_num' => 'U058FG', 'grade' => '7', 'gender' => 'ស្រី', 'age' => 12, 'owner_name' => 'ស៊ុយ ចន្ធី', 'owner_job' => 'ឱសថការី', 'income' => '$1,700', 'avatar' => 'https://i.pravatar.cc/150?img=18'],
            ['name' => 'ពេទ្យ វិសាល', 'reg_num' => 'U059GH', 'grade' => '9', 'gender' => 'ប្រុស', 'age' => 14, 'owner_name' => 'ពេទ្យ សុខុម', 'owner_job' => 'អ្នក IT', 'income' => '$2,000', 'avatar' => 'https://i.pravatar.cc/150?img=19'],
            ['name' => 'ឆន ស្រីពៅ', 'reg_num' => 'U060HI', 'grade' => '4', 'gender' => 'ស្រី', 'age' => 9, 'owner_name' => 'ឆន ម៉ាលីស', 'owner_job' => 'មេផ្ទះ', 'income' => '$350', 'avatar' => 'https://i.pravatar.cc/150?img=20'],
        ]);
    }
}