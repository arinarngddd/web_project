<?php
function front_get($request) {
  $reviews = array();
  $team = array();
  $faq = array();

  try {
    $reviews = db_query("SELECT * FROM reviews WHERE active = 1 ORDER BY sort_order ASC");
    $team = db_query("SELECT * FROM team_members WHERE active = 1 ORDER BY sort_order ASC");
    $faq = db_query("SELECT * FROM faq WHERE active = 1 ORDER BY sort_order ASC");
  } catch (Exception $e) {
    // БД не настроена — используем дефолтный контент из шаблонов
  }

  $content = '';
  $content .= theme('header_block');
  $content .= theme('services_block');
  $content .= theme('support_block');
  $content .= theme('plan_block');
  $content .= theme('team_block', array('team' => $team));
  $content .= theme('cases_block');
  $content .= theme('reviews_block', array('reviews' => $reviews));
  $content .= theme('partners_block');
  $content .= theme('faq_block', array('faq' => $faq));
  $content .= theme('webform_block', array('csrf' => csrf_field()));

  return $content;
}
