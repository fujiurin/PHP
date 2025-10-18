<?php
//関数

function searchCityTime($city_name) //サーチシティタイムという関数の引数は＄シティ＿ネーム
{
  require('config/cities.php'); //requir＝別ファイルに書かれた処理を実行する、なのでコンフィグの中にある、シティーズｐｈｐの処理を実行してね

  foreach ($cities as $city)//上に記述しているcities.phpから、$citiesの情報を一つずつ$cityに取り出して繰り返し処理してね
    {
        if ($city['name'] === $city_name)//$cityの名前が$city_nameと一致してたらこの処理してね
        {
           $date_time = new DateTime('', new DateTimeZone($city['time_zone']));
           $time = $date_time->format('H:i');
           $city['time'] = $time;

           return $city;
         }
    }
}

