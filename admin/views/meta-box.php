<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<div class="ss-wrap">

  <!-- タイプ選択 -->
  <div class="ss-row ss-type-selector">
    <label class="ss-label">Schemaタイプ</label>
    <select name="mogura_schema_spark[type]" id="ss-type-select">
      <?php foreach ( $types as $value => $label ) : ?>
        <option value="<?php echo esc_attr( $value ); ?>" <?php selected( $type, $value ); ?>>
          <?php echo esc_html( $label ); ?>
        </option>
      <?php endforeach; ?>
    </select>
    <?php
    $post_type    = get_post_type( $post->ID );
    $default_type = Mogura_Schema_Spark_Manager::get_default_type( $post_type );
    $type_labels  = Mogura_Schema_Spark_Manager::schema_types();
    $default_label = isset( $type_labels[ $default_type ] ) ? $type_labels[ $default_type ] : $default_type;
    ?>
    <p class="ss-hint">
      この投稿タイプのデフォルト: <strong><?php echo esc_html( $default_label ); ?></strong>
      &nbsp;—&nbsp;<a href="<?php echo esc_url( admin_url( 'options-general.php?page=mogura-schema-spark' ) ); ?>">デフォルト設定を変更</a>
    </p>
  </div>

  <!-- Article -->
  <div class="ss-panel" data-type="Article">
    <h4 class="ss-panel-title">記事情報</h4>
    <div class="ss-row">
      <label class="ss-label">記事タイプ</label>
      <select name="mogura_schema_spark[article_type]">
        <option value="Article"      <?php selected( $data['article_type'] ?? '', 'Article' ); ?>>Article（記事）</option>
        <option value="BlogPosting"  <?php selected( $data['article_type'] ?? '', 'BlogPosting' ); ?>>BlogPosting（ブログ）</option>
        <option value="NewsArticle"  <?php selected( $data['article_type'] ?? '', 'NewsArticle' ); ?>>NewsArticle（ニュース）</option>
      </select>
    </div>
    <div class="ss-row">
      <label class="ss-label">見出し（headline）</label>
      <input type="text" name="mogura_schema_spark[headline]" value="<?php echo esc_attr( $data['headline'] ?? '' ); ?>" placeholder="空白の場合は投稿タイトルを使用" class="ss-input-full">
    </div>
    <div class="ss-row">
      <label class="ss-label">説明文</label>
      <textarea name="mogura_schema_spark[description]" rows="3" class="ss-input-full" placeholder="記事の概要を入力（空白の場合は出力しません）"><?php echo esc_textarea( $data['description'] ?? '' ); ?></textarea>
    </div>
    <div class="ss-row">
      <label class="ss-label">著者名</label>
      <input type="text" name="mogura_schema_spark[author_name]" value="<?php echo esc_attr( $data['author_name'] ?? '' ); ?>" placeholder="空白の場合は投稿者名を使用" class="ss-input-full">
    </div>
  </div>

  <!-- WebPage -->
  <div class="ss-panel" data-type="WebPage">
    <h4 class="ss-panel-title">Webページ情報</h4>
    <div class="ss-row">
      <label class="ss-label">ページタイプ</label>
      <select name="mogura_schema_spark[webpage_type]">
        <option value="WebPage"        <?php selected( $data['webpage_type'] ?? '', 'WebPage' ); ?>>WebPage（汎用）</option>
        <option value="AboutPage"      <?php selected( $data['webpage_type'] ?? '', 'AboutPage' ); ?>>AboutPage（会社概要）</option>
        <option value="ContactPage"    <?php selected( $data['webpage_type'] ?? '', 'ContactPage' ); ?>>ContactPage（お問い合わせ）</option>
        <option value="CollectionPage" <?php selected( $data['webpage_type'] ?? '', 'CollectionPage' ); ?>>CollectionPage（一覧）</option>
      </select>
    </div>
    <div class="ss-row">
      <label class="ss-label">ページ名</label>
      <input type="text" name="mogura_schema_spark[headline]" value="<?php echo esc_attr( $data['headline'] ?? '' ); ?>" placeholder="空白の場合はページタイトルを使用" class="ss-input-full">
    </div>
    <div class="ss-row">
      <label class="ss-label">説明文</label>
      <textarea name="mogura_schema_spark[description]" rows="3" class="ss-input-full" placeholder="ページの概要（空白の場合は出力しません）"><?php echo esc_textarea( $data['description'] ?? '' ); ?></textarea>
    </div>
  </div>

  <!-- FAQPage -->
  <div class="ss-panel" data-type="FAQPage">
    <h4 class="ss-panel-title">FAQ（よくある質問）</h4>
    <p class="ss-hint">質問と回答を入力してください。行を追加するには「＋ 質問を追加」を押してください。</p>
    <div id="ss-faq-list">
      <?php
      $faq_items = $data['faq_items'] ?? [];
      if ( empty( $faq_items ) ) $faq_items = [ [ 'q' => '', 'a' => '' ] ];
      foreach ( $faq_items as $i => $item ) :
      ?>
      <div class="ss-faq-item">
        <div class="ss-faq-handle">Q<?php echo absint( $i ) + 1; ?></div>
        <div class="ss-faq-fields">
          <input type="text" name="mogura_schema_spark[faq_items][<?php echo absint( $i ); ?>][q]" value="<?php echo esc_attr( $item['q'] ?? '' ); ?>" placeholder="質問" class="ss-input-full ss-faq-q">
          <textarea name="mogura_schema_spark[faq_items][<?php echo absint( $i ); ?>][a]" rows="3" class="ss-input-full ss-faq-a" placeholder="回答"><?php echo esc_textarea( $item['a'] ?? '' ); ?></textarea>
        </div>
        <button type="button" class="ss-remove-faq button">削除</button>
      </div>
      <?php endforeach; ?>
    </div>
    <button type="button" id="ss-add-faq" class="button">＋ 質問を追加</button>
  </div>

  <!-- LocalBusiness -->
  <div class="ss-panel" data-type="LocalBusiness">
    <h4 class="ss-panel-title">ビジネス情報</h4>
    <div class="ss-row">
      <label class="ss-label">ビジネスタイプ</label>
      <select name="mogura_schema_spark[business_type]">
        <option value="LocalBusiness"  <?php selected( $data['business_type'] ?? '', 'LocalBusiness' ); ?>>LocalBusiness（汎用）</option>
        <option value="Restaurant"     <?php selected( $data['business_type'] ?? '', 'Restaurant' ); ?>>Restaurant（レストラン）</option>
        <option value="MedicalClinic"  <?php selected( $data['business_type'] ?? '', 'MedicalClinic' ); ?>>MedicalClinic（クリニック）</option>
        <option value="LegalService"   <?php selected( $data['business_type'] ?? '', 'LegalService' ); ?>>LegalService（士業）</option>
        <option value="Store"          <?php selected( $data['business_type'] ?? '', 'Store' ); ?>>Store（店舗）</option>
        <option value="BeautySalon"    <?php selected( $data['business_type'] ?? '', 'BeautySalon' ); ?>>BeautySalon（美容室）</option>
      </select>
    </div>
    <div class="ss-row">
      <label class="ss-label">店舗・会社名</label>
      <input type="text" name="mogura_schema_spark[business_name]" value="<?php echo esc_attr( $data['business_name'] ?? '' ); ?>" placeholder="空白の場合はサイト名を使用" class="ss-input-full">
    </div>
    <div class="ss-row">
      <label class="ss-label">電話番号</label>
      <input type="text" name="mogura_schema_spark[telephone]" value="<?php echo esc_attr( $data['telephone'] ?? '' ); ?>" placeholder="例: 03-0000-0000" class="ss-input-half">
    </div>
    <div class="ss-row">
      <label class="ss-label">URL</label>
      <input type="url" name="mogura_schema_spark[url]" value="<?php echo esc_attr( $data['url'] ?? '' ); ?>" placeholder="https://" class="ss-input-full">
    </div>
    <div class="ss-row">
      <label class="ss-label">価格帯</label>
      <input type="text" name="mogura_schema_spark[price_range]" value="<?php echo esc_attr( $data['price_range'] ?? '' ); ?>" placeholder="例: ¥¥ / ¥¥¥" class="ss-input-half">
    </div>
    <h4 class="ss-panel-title ss-mt">住所</h4>
    <div class="ss-row">
      <label class="ss-label">郵便番号</label>
      <input type="text" name="mogura_schema_spark[postal_code]" value="<?php echo esc_attr( $data['postal_code'] ?? '' ); ?>" placeholder="例: 150-0001" class="ss-input-half">
    </div>
    <div class="ss-row">
      <label class="ss-label">都道府県</label>
      <input type="text" name="mogura_schema_spark[address_region]" value="<?php echo esc_attr( $data['address_region'] ?? '' ); ?>" placeholder="例: 東京都" class="ss-input-half">
    </div>
    <div class="ss-row">
      <label class="ss-label">市区町村</label>
      <input type="text" name="mogura_schema_spark[address_city]" value="<?php echo esc_attr( $data['address_city'] ?? '' ); ?>" placeholder="例: 渋谷区" class="ss-input-half">
    </div>
    <div class="ss-row">
      <label class="ss-label">番地・建物名</label>
      <input type="text" name="mogura_schema_spark[street_address]" value="<?php echo esc_attr( $data['street_address'] ?? '' ); ?>" placeholder="例: 渋谷1-2-3" class="ss-input-full">
    </div>
    <div class="ss-row">
      <label class="ss-label">緯度</label>
      <input type="text" name="mogura_schema_spark[latitude]" value="<?php echo esc_attr( $data['latitude'] ?? '' ); ?>" placeholder="例: 35.658581" class="ss-input-half">
    </div>
    <div class="ss-row">
      <label class="ss-label">経度</label>
      <input type="text" name="mogura_schema_spark[longitude]" value="<?php echo esc_attr( $data['longitude'] ?? '' ); ?>" placeholder="例: 139.745433" class="ss-input-half">
    </div>
    <h4 class="ss-panel-title ss-mt">営業時間</h4>
    <p class="ss-hint">形式: Mo-Fr 09:00-18:00 / Sa 10:00-17:00 など</p>
    <div id="ss-hours-list">
      <?php
      $hours = $data['opening_hours'] ?? [ '' ];
      foreach ( $hours as $hi => $hour ) :
      ?>
      <div class="ss-hours-item">
        <input type="text" name="mogura_schema_spark[opening_hours][<?php echo absint( $hi ); ?>]" value="<?php echo esc_attr( $hour ); ?>" placeholder="例: Mo-Fr 09:00-18:00" class="ss-input-full">
        <button type="button" class="ss-remove-hours button">削除</button>
      </div>
      <?php endforeach; ?>
    </div>
    <button type="button" id="ss-add-hours" class="button">＋ 営業時間を追加</button>
  </div>

  <!-- Organization -->
  <div class="ss-panel" data-type="Organization">
    <h4 class="ss-panel-title">組織・企業情報</h4>
    <div class="ss-row">
      <label class="ss-label">組織名</label>
      <input type="text" name="mogura_schema_spark[org_name]" value="<?php echo esc_attr( $data['org_name'] ?? '' ); ?>" placeholder="空白の場合はサイト名を使用" class="ss-input-full">
    </div>
    <div class="ss-row">
      <label class="ss-label">URL</label>
      <input type="url" name="mogura_schema_spark[org_url]" value="<?php echo esc_attr( $data['org_url'] ?? '' ); ?>" placeholder="https://" class="ss-input-full">
    </div>
    <div class="ss-row">
      <label class="ss-label">説明</label>
      <textarea name="mogura_schema_spark[org_description]" rows="3" class="ss-input-full"><?php echo esc_textarea( $data['org_description'] ?? '' ); ?></textarea>
    </div>
    <div class="ss-row">
      <label class="ss-label">電話番号</label>
      <input type="text" name="mogura_schema_spark[org_telephone]" value="<?php echo esc_attr( $data['org_telephone'] ?? '' ); ?>" class="ss-input-half">
    </div>
    <div class="ss-row">
      <label class="ss-label">メールアドレス</label>
      <input type="email" name="mogura_schema_spark[org_email]" value="<?php echo esc_attr( $data['org_email'] ?? '' ); ?>" class="ss-input-full">
    </div>
    <h4 class="ss-panel-title ss-mt">SNS / sameAs</h4>
    <?php
    $sns = [
      'sns_twitter'   => ['X（Twitter）', 'https://x.com/'],
      'sns_facebook'  => ['Facebook',     'https://www.facebook.com/'],
      'sns_instagram' => ['Instagram',    'https://www.instagram.com/'],
      'sns_youtube'   => ['YouTube',      'https://www.youtube.com/'],
      'sns_linkedin'  => ['LinkedIn',     'https://www.linkedin.com/'],
    ];
    foreach ( $sns as $key => [$label, $placeholder] ) :
    ?>
    <div class="ss-row">
      <label class="ss-label"><?php echo esc_html( $label ); ?></label>
      <input type="url" name="mogura_schema_spark[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $data[ $key ] ?? '' ); ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>" class="ss-input-full">
    </div>
    <?php endforeach; ?>
  </div>

  <!-- BreadcrumbList -->
  <div class="ss-panel" data-type="BreadcrumbList">
    <h4 class="ss-panel-title">パンくずリスト</h4>
    <p class="ss-hint">手動で設定する場合は以下に入力してください。空白の場合はWordPressの構造から自動生成します。</p>
    <div id="ss-breadcrumb-list">
      <?php
      $bc_items = $data['breadcrumb_items'] ?? [];
      if ( empty( $bc_items ) ) $bc_items = [ [ 'name' => '', 'url' => '' ] ];
      foreach ( $bc_items as $bi => $bc ) :
      ?>
      <div class="ss-bc-item">
        <span class="ss-bc-pos"><?php echo absint( $bi ) + 1; ?></span>
        <input type="text" name="mogura_schema_spark[breadcrumb_items][<?php echo absint( $bi ); ?>][name]" value="<?php echo esc_attr( $bc['name'] ?? '' ); ?>" placeholder="ラベル" class="ss-input-bc-name">
        <input type="url"  name="mogura_schema_spark[breadcrumb_items][<?php echo absint( $bi ); ?>][url]"  value="<?php echo esc_attr( $bc['url'] ?? '' ); ?>"  placeholder="URL" class="ss-input-bc-url">
        <button type="button" class="ss-remove-bc button">削除</button>
      </div>
      <?php endforeach; ?>
    </div>
    <button type="button" id="ss-add-bc" class="button">＋ 項目を追加</button>
  </div>

  <!-- WebSite -->
  <div class="ss-panel" data-type="WebSite">
    <h4 class="ss-panel-title">Webサイト情報</h4>
    <div class="ss-row">
      <label class="ss-label">サイト名</label>
      <input type="text" name="mogura_schema_spark[site_name]" value="<?php echo esc_attr( $data['site_name'] ?? '' ); ?>" placeholder="空白の場合はサイト名を使用" class="ss-input-full">
    </div>
    <div class="ss-row">
      <label class="ss-label">サイト説明</label>
      <textarea name="mogura_schema_spark[site_description]" rows="3" class="ss-input-full"><?php echo esc_textarea( $data['site_description'] ?? '' ); ?></textarea>
    </div>
    <div class="ss-row">
      <label class="ss-label">
        <input type="checkbox" name="mogura_schema_spark[enable_searchaction]" value="1" <?php checked( ! empty( $data['enable_searchaction'] ) ); ?>>
        サイト内検索（SearchAction）を有効にする
      </label>
      <p class="ss-hint">Googleの検索結果にサイト内検索ボックスを表示できます。</p>
    </div>
  </div>

</div><!-- .ss-wrap -->
