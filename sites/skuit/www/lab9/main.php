<?
class Book 
{
    public $title;
    public $author;
    public $year; 


    public function __construct($title, $author, $year) 
    {
        $this->title = $title;
        $this->author = $author;
        $this->year = $year;
    }


    public function isOld() 
    {
        $year = date("Y");
        $difference = $year - $this->year;
        if ($difference > 50) {
            $difference = true;
        } else {
            $difference = false;
        }

        return true;
    }



    public function getInfo() 
    {
        return $this->title . ' ' .$this->author . ' ' .$this->year. '<br>';
    }

    

}




$book1 = new Book('451 градус по фаренгейту', 'Рэй Брэдбери', 1953);
echo $book1-> getInfo();

$book2 = new Book('Все лето в один день', 'Рэй Брэдбери', 1954);
echo $book2-> getInfo();

$book3 = new Book('Последний лист', 'О.Генри', 1907);
echo $book3-> getInfo();


?>



<?
class Student
{
    public $name;
    public $age;
    public $favouriteSubject;


    public function __construct($name, $age, $favouriteSubject) 
    {
        $this->name = $name;
        $this->age  = $age;
        $this->favouriteSubject = $favouriteSubject;
    }
    

    public function getInfo() 
    {
        return $this->name . ' ' .$this->age . ' ' .$this->favouriteSubject. '<br>';
    }
}


$stud1 = new Student('Петр', 17, 'Литература');
echo $stud1-> getInfo();

$stud2 = new Student('Василий', 18, 'География');
echo $stud2-> getInfo();

$stud3 = new Student('Георгий', 17, 'Русский язык');
echo $stud3-> getInfo();



?>