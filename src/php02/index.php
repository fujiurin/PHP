<!-- 検索画面のHTML -->

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>World Clock</title>
  <link rel="stylesheet" href="css/sanitize.css">  <!-- リセットCSS -->
  <link rel="stylesheet" href="css/common.css">  <!-- ヘッダーのCSS -->
  <link rel="stylesheet" href="css/index.css">  <!-- 検索画面のCSS -->
</head>

<body>
  <header class="header"><!-- ヘッダー全体 -->
    <div class="header__inner"><!-- ヘッダー黒い部分 -->
      <a class="header__logo" href="/php02/index.php"><!-- aタグで、検索後の画面から、「world clock」をクリックすることで検索画面に戻せる、絶対パス」 -->
        World Clock
      </a>
    </div>
  </header>

  <main>
    <div class="search-form__content">
      <div class="search-form__heading">
        <h2 class="search-form__content-title">日本と世界の時間を比較</h2><!-- タイトル -->
      </div>

      <form class="search-form" action="result.php" method="get"><!-- フォームタグ 、アクションは送信先なので「result.css」を指定（そうすることで「検索」を押したときに「result.css」のHTMLページに飛ぶ、「検索なのでget」）-->
        <div class="search-form__item"><!-- プルダウン全体 -->
          <select class="search-form__item-select" name="city"><!-- セレクトボックス -->
            <option value="シドニー">シドニー</option><!-- セレクトボックス内の選択肢、「value」は選択肢ごとの名前-->
            <option value="上海">上海</option>
            <option value="モスクワ">モスクワ</option>
            <option value="ロンドン">ロンドン</option>
            <option value="ヨハネスブルグ">ヨハネスブルグ</option>
            <option value="ニューヨーク">ニューヨーク</option>
          </select>
        </div>
      
        <div class="search-form__button">
          <button class="search-form__button-submit" type="submit"><!-- インプットタグ、サブミットにすることで「送信ボタン」を作る -->
            検索
          </button>
        </div>

        <!-- 「input」タグの「type」「name」「value」は必要なものだけ記述すればよい -->
      </form>
    </div>
  </main>
</body>

</html>
