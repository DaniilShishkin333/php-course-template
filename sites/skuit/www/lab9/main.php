<?
class Book {
public $title;
public $author;
public $year;   
   public function getInfo() {
   return $this->title; $this->author; $this->year;


$book1 = new Book();
$book1->title = "451 градус по фарангейту";
$book1->author = "Рэй Брэдбери";
$book1->year = 1853;


$book2 = new Book();
$book2->title = "Все лето в один день";
$book2->author = "Рэй Брэдбери";
$book2->year = 1954;


$book3 = new Book();
$book3->title = "Последний лист";
$book3->author = "О.Генри";
$book3->year = 1907;
}
}
?>