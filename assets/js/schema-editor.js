(function ($) {
  'use strict';

  var faqIndex;
  var bcIndex;
  var hoursIndex;

  function showPanel(type) {
    $('.ss-panel').removeClass('ss-active');
    if (type && type !== 'none') {
      $('.ss-panel[data-type="' + type + '"]').addClass('ss-active');
    }
  }

  function reindexFaq() {
    $('#ss-faq-list .ss-faq-item').each(function (i) {
      $(this).find('.ss-faq-handle').text('Q' + (i + 1));
      $(this).find('input').attr('name', 'schema_star[faq_items][' + i + '][q]');
      $(this).find('textarea').attr('name', 'schema_star[faq_items][' + i + '][a]');
    });
    faqIndex = $('#ss-faq-list .ss-faq-item').length;
  }

  function reindexBc() {
    $('#ss-breadcrumb-list .ss-bc-item').each(function (i) {
      $(this).find('.ss-bc-pos').text(i + 1);
      $(this).find('input[placeholder="ラベル"]').attr('name', 'schema_star[breadcrumb_items][' + i + '][name]');
      $(this).find('input[placeholder="URL"]').attr('name', 'schema_star[breadcrumb_items][' + i + '][url]');
    });
    bcIndex = $('#ss-breadcrumb-list .ss-bc-item').length;
  }

  function reindexHours() {
    $('#ss-hours-list .ss-hours-item').each(function (i) {
      $(this).find('input').attr('name', 'schema_star[opening_hours][' + i + ']');
    });
    hoursIndex = $('#ss-hours-list .ss-hours-item').length;
  }

  // ========== ページ個別設定: クイック保存 ==========
  function showQuickMsg( type, text ) {
    var $msg = $( '#ss-quick-save-msg' );
    $msg.removeClass( 'ss-success ss-error' ).addClass( type ).text( text ).show();
    setTimeout( function () { $msg.fadeOut(); }, 3000 );
  }

  $( document ).on( 'change', '.ss-quick-type', function () {
    var $select   = $( this );
    var postId    = $select.data( 'post-id' );
    var schemaType = $select.val();
    var nonce     = $( '#ss-quick-nonce' ).val();

    if ( ! nonce ) return; // メタボックスページでは動かさない

    $select.prop( 'disabled', true );

    $.post( ajaxurl, {
      action:      'schema_star_quick_save',
      nonce:       nonce,
      post_id:     postId,
      schema_type: schemaType,
    }, function ( res ) {
      if ( res.success ) {
        showQuickMsg( 'ss-success', '✓ ' + res.data.message );
      } else {
        showQuickMsg( 'ss-error', '✗ ' + ( res.data.message || '保存に失敗しました' ) );
      }
    } ).fail( function () {
      showQuickMsg( 'ss-error', '✗ 通信エラーが発生しました' );
    } ).always( function () {
      $select.prop( 'disabled', false );
    } );
  } );

  $(document).ready(function () {
    // 初期化
    var currentType = $('#ss-type-select').val();
    showPanel(currentType);
    faqIndex   = $('#ss-faq-list .ss-faq-item').length;
    bcIndex    = $('#ss-breadcrumb-list .ss-bc-item').length;
    hoursIndex = $('#ss-hours-list .ss-hours-item').length;

    // タイプ切り替え
    $('#ss-type-select').on('change', function () {
      showPanel($(this).val());
    });

    // FAQ追加
    $('#ss-add-faq').on('click', function () {
      var html = '<div class="ss-faq-item">'
        + '<div class="ss-faq-handle">Q' + (faqIndex + 1) + '</div>'
        + '<div class="ss-faq-fields">'
        + '<input type="text" name="schema_star[faq_items][' + faqIndex + '][q]" placeholder="質問" class="ss-input-full ss-faq-q">'
        + '<textarea name="schema_star[faq_items][' + faqIndex + '][a]" rows="3" class="ss-input-full ss-faq-a" placeholder="回答"></textarea>'
        + '</div>'
        + '<button type="button" class="ss-remove-faq button">削除</button>'
        + '</div>';
      $('#ss-faq-list').append(html);
      faqIndex++;
    });

    // FAQ削除
    $(document).on('click', '.ss-remove-faq', function () {
      $(this).closest('.ss-faq-item').remove();
      reindexFaq();
    });

    // パンくず追加
    $('#ss-add-bc').on('click', function () {
      var html = '<div class="ss-bc-item">'
        + '<span class="ss-bc-pos">' + (bcIndex + 1) + '</span>'
        + '<input type="text" name="schema_star[breadcrumb_items][' + bcIndex + '][name]" placeholder="ラベル" class="ss-input-bc-name">'
        + '<input type="url"  name="schema_star[breadcrumb_items][' + bcIndex + '][url]"  placeholder="URL"   class="ss-input-bc-url">'
        + '<button type="button" class="ss-remove-bc button">削除</button>'
        + '</div>';
      $('#ss-breadcrumb-list').append(html);
      bcIndex++;
    });

    // パンくず削除
    $(document).on('click', '.ss-remove-bc', function () {
      $(this).closest('.ss-bc-item').remove();
      reindexBc();
    });

    // 営業時間追加
    $('#ss-add-hours').on('click', function () {
      var html = '<div class="ss-hours-item">'
        + '<input type="text" name="schema_star[opening_hours][' + hoursIndex + ']" placeholder="例: Mo-Fr 09:00-18:00" class="ss-input-full">'
        + '<button type="button" class="ss-remove-hours button">削除</button>'
        + '</div>';
      $('#ss-hours-list').append(html);
      hoursIndex++;
    });

    // 営業時間削除
    $(document).on('click', '.ss-remove-hours', function () {
      $(this).closest('.ss-hours-item').remove();
      reindexHours();
    });
  });

})(jQuery);
