<?php if ( ! defined( 'ABSPATH' ) ) exit;

$active_tab = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'defaults';
$base_url   = admin_url( 'options-general.php?page=mogura-schema-spark' );
?>

<div class="wrap ss-settings-wrap">
  <h1>⭐ Mogura Schema Spark</h1>

  <nav class="nav-tab-wrapper ss-tab-nav">
    <a href="<?php echo esc_url( $base_url . '&tab=defaults' ); ?>" class="nav-tab <?php echo $active_tab === 'defaults' ? 'nav-tab-active' : ''; ?>">
      デフォルト設定
    </a>
    <a href="<?php echo esc_url( $base_url . '&tab=pages' ); ?>" class="nav-tab <?php echo $active_tab === 'pages' ? 'nav-tab-active' : ''; ?>">
      ページ個別設定
    </a>
    <a href="<?php echo esc_url( $base_url . '&tab=siteinfo' ); ?>" class="nav-tab <?php echo $active_tab === 'siteinfo' ? 'nav-tab-active' : ''; ?>">
      サイト情報
    </a>
  </nav>

  <div class="ss-tab-content">

    <?php if ( $active_tab === 'defaults' ) : ?>
    <!-- ========== タブ1: デフォルト設定 ========== -->
    <?php settings_errors( 'mogura_schema_spark_defaults' ); ?>
    <form method="post" action="options.php">
      <?php settings_fields( 'mogura_schema_spark_settings_group' ); ?>
      <input type="hidden" name="_ss_tab" value="defaults">

      <p class="ss-tab-desc">投稿タイプごとに自動で適用するSchemaタイプを設定します。個別ページで「デフォルトを使用」を選ぶと、ここの設定が反映されます。</p>

      <table class="widefat ss-defaults-table">
        <thead>
          <tr>
            <th>投稿タイプ</th>
            <th>デフォルトのSchemaタイプ</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $post_types     = get_post_types( [ 'public' => true ], 'objects' );
          $schema_options = Mogura_Schema_Spark_Manager::post_type_schema_options();
          $opt            = Mogura_Schema_Spark_Manager::OPTION_KEY;

          foreach ( $post_types as $pt ) :
            if ( $pt->name === 'attachment' ) continue;
            $current = $settings['post_type_defaults'][ $pt->name ]
              ?? ( $pt->name === 'post' ? 'Article' : ( $pt->name === 'page' ? 'WebPage' : 'none' ) );
          ?>
          <tr>
            <td>
              <strong><?php echo esc_html( $pt->label ); ?></strong>
              <code class="ss-pt-code"><?php echo esc_html( $pt->name ); ?></code>
            </td>
            <td>
              <select name="<?php echo esc_attr( $opt ); ?>[post_type_defaults][<?php echo esc_attr( $pt->name ); ?>]" class="ss-select">
                <?php foreach ( $schema_options as $value => $label ) : ?>
                  <option value="<?php echo esc_attr( $value ); ?>" <?php selected( $current, $value ); ?>>
                    <?php echo esc_html( $label ); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <?php submit_button( '保存する' ); ?>
    </form>

    <?php elseif ( $active_tab === 'pages' ) : ?>
    <!-- ========== タブ2: ページ個別設定 ========== -->
    <p class="ss-tab-desc">各ページ・投稿のSchemaタイプをここで確認・変更できます。「詳細」から個別の値（FAQ内容・住所など）も編集できます。</p>

    <?php
    $paged     = isset( $_GET['paged'] ) ? max( 1, intval( $_GET['paged'] ) ) : 1;
    $per_page  = 20;
    $all_types = [ 'post', 'page' ];

    // カスタム投稿タイプも追加
    $cpts = get_post_types( [ 'public' => true, '_builtin' => false ], 'names' );
    $all_types = array_merge( $all_types, array_values( $cpts ) );
    $all_types = array_filter( $all_types, fn( $pt ) => $pt !== 'attachment' );

    $query = new WP_Query( [
      'post_type'      => array_values( $all_types ),
      'post_status'    => [ 'publish', 'draft' ],
      'posts_per_page' => $per_page,
      'paged'          => $paged,
      'orderby'        => 'post_type',
      'order'          => 'ASC',
    ] );

    $schema_options_with_default = [ 'default' => '（デフォルトを使用）' ] + Mogura_Schema_Spark_Manager::post_type_schema_options();
    ?>

    <div id="ss-quick-save-msg" class="ss-save-msg" style="display:none;"></div>

    <table class="widefat ss-pages-table">
      <thead>
        <tr>
          <th>タイトル</th>
          <th>種別</th>
          <th>Schemaタイプ</th>
          <th>ステータス</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php if ( $query->have_posts() ) : ?>
        <?php while ( $query->have_posts() ) : $query->the_post();
          $pid       = get_the_ID();
          $meta      = Mogura_Schema_Spark_Manager::get( $pid );
          $cur_type  = isset( $meta['type'] ) && $meta['type'] !== '' ? $meta['type'] : 'default';
          $pt_obj    = get_post_type_object( get_post_type() );
          $status    = get_post_status();
          $status_label = $status === 'publish' ? '<span class="ss-badge ss-badge-pub">公開</span>' : '<span class="ss-badge ss-badge-draft">下書き</span>';
        ?>
        <tr data-post-id="<?php echo esc_attr( $pid ); ?>">
          <td class="ss-col-title">
            <strong><?php the_title(); ?></strong>
            <?php if ( $status === 'publish' ) : ?>
              <a href="<?php echo esc_url( get_permalink() ); ?>" target="_blank" class="ss-ext-link">↗</a>
            <?php endif; ?>
          </td>
          <td><?php echo esc_html( $pt_obj->label ); ?></td>
          <td>
            <select class="ss-quick-type ss-select" data-post-id="<?php echo esc_attr( $pid ); ?>">
              <?php foreach ( $schema_options_with_default as $value => $label ) : ?>
                <option value="<?php echo esc_attr( $value ); ?>" <?php selected( $cur_type, $value ); ?>>
                  <?php echo esc_html( $label ); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </td>
          <td><?php echo wp_kses( $status_label, [ 'span' => [ 'class' => [] ] ] ); ?></td>
          <td>
            <a href="<?php echo esc_url( get_edit_post_link( $pid ) ); ?>" class="button button-small">詳細設定</a>
          </td>
        </tr>
        <?php endwhile; wp_reset_postdata(); ?>
        <?php else : ?>
        <tr><td colspan="5" style="text-align:center; color:#999;">投稿・固定ページが見つかりませんでした</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <?php
    // ページネーション
    $total_pages = $query->max_num_pages;
    if ( $total_pages > 1 ) :
      echo '<div class="ss-pagination tablenav-pages">';
      for ( $i = 1; $i <= $total_pages; $i++ ) :
        $url = esc_url( $base_url . '&tab=pages&paged=' . $i );
        if ( $i === $paged ) {
          echo '<span class="current">' . absint( $i ) . '</span> ';
        } else {
          echo '<a href="' . esc_url( $url ) . '">' . absint( $i ) . '</a> ';
        }
      endfor;
      echo '</div>';
    endif;
    ?>

    <input type="hidden" id="ss-quick-nonce" value="<?php echo esc_attr( wp_create_nonce( 'mogura_schema_spark_quick_save' ) ); ?>">

    <?php elseif ( $active_tab === 'siteinfo' ) : ?>
    <!-- ========== タブ3: サイト情報 ========== -->
    <?php settings_errors( 'mogura_schema_spark_siteinfo' ); ?>
    <form method="post" action="options.php">
      <?php settings_fields( 'mogura_schema_spark_settings_group' ); ?>
      <input type="hidden" name="_ss_tab" value="siteinfo">

      <p class="ss-tab-desc">OrganizationやWebSiteタイプを使う際のグローバルな情報を設定します。各ページで個別設定がない場合にここの値が使われます。</p>

      <?php
      $org  = $settings['org']  ?? [];
      $site = $settings['site'] ?? [];
      $opt  = Mogura_Schema_Spark_Manager::OPTION_KEY;
      ?>

      <h2>組織・企業情報</h2>
      <table class="form-table" role="presentation">
        <tr>
          <th><label>組織名</label></th>
          <td><input type="text" name="<?php echo esc_attr( $opt ); ?>[org][org_name]" value="<?php echo esc_attr( $org['org_name'] ?? '' ); ?>" class="regular-text" placeholder="<?php echo esc_attr( get_bloginfo('name') ); ?>"></td>
        </tr>
        <tr>
          <th><label>URL</label></th>
          <td><input type="url" name="<?php echo esc_attr( $opt ); ?>[org][org_url]" value="<?php echo esc_attr( $org['org_url'] ?? '' ); ?>" class="regular-text" placeholder="<?php echo esc_url( home_url('/') ); ?>"></td>
        </tr>
        <tr>
          <th><label>説明</label></th>
          <td><textarea name="<?php echo esc_attr( $opt ); ?>[org][org_description]" rows="3" class="large-text"><?php echo esc_textarea( $org['org_description'] ?? '' ); ?></textarea></td>
        </tr>
        <tr>
          <th><label>電話番号</label></th>
          <td><input type="text" name="<?php echo esc_attr( $opt ); ?>[org][org_telephone]" value="<?php echo esc_attr( $org['org_telephone'] ?? '' ); ?>" class="regular-text" placeholder="03-0000-0000"></td>
        </tr>
        <tr>
          <th><label>メールアドレス</label></th>
          <td><input type="email" name="<?php echo esc_attr( $opt ); ?>[org][org_email]" value="<?php echo esc_attr( $org['org_email'] ?? '' ); ?>" class="regular-text"></td>
        </tr>
        <tr>
          <th>SNS / sameAs</th>
          <td>
            <?php
            $sns_list = [
              'sns_twitter'   => 'X（Twitter）',
              'sns_facebook'  => 'Facebook',
              'sns_instagram' => 'Instagram',
              'sns_youtube'   => 'YouTube',
              'sns_linkedin'  => 'LinkedIn',
            ];
            foreach ( $sns_list as $key => $label ) :
            ?>
            <p style="margin:0 0 8px; display:flex; align-items:center; gap:8px;">
              <label style="min-width:110px; color:#555;"><?php echo esc_html($label); ?></label>
              <input type="url" name="<?php echo esc_attr( $opt ); ?>[org][<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr( $org[$key] ?? '' ); ?>" class="regular-text" placeholder="https://">
            </p>
            <?php endforeach; ?>
          </td>
        </tr>
      </table>

      <h2>Webサイト情報</h2>
      <table class="form-table" role="presentation">
        <tr>
          <th><label>サイト名</label></th>
          <td><input type="text" name="<?php echo esc_attr( $opt ); ?>[site][site_name]" value="<?php echo esc_attr( $site['site_name'] ?? '' ); ?>" class="regular-text" placeholder="<?php echo esc_attr( get_bloginfo('name') ); ?>"></td>
        </tr>
        <tr>
          <th><label>サイト説明</label></th>
          <td><textarea name="<?php echo esc_attr( $opt ); ?>[site][site_description]" rows="3" class="large-text"><?php echo esc_textarea( $site['site_description'] ?? '' ); ?></textarea></td>
        </tr>
        <tr>
          <th>サイト内検索</th>
          <td>
            <label>
              <input type="checkbox" name="<?php echo esc_attr( $opt ); ?>[site][enable_searchaction]" value="1" <?php checked( ! empty( $site['enable_searchaction'] ) ); ?>>
              SearchActionを有効にする（Google検索にサイト内検索ボックスを表示）
            </label>
          </td>
        </tr>
      </table>

      <?php submit_button( '保存する' ); ?>
    </form>

    <?php endif; ?>

  </div><!-- .ss-tab-content -->
</div><!-- .ss-settings-wrap -->
