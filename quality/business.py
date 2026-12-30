"""Create a disposable Playground blueprint. Run only on an empty test site."""
from pathlib import Path
import json,zipfile
root=Path(__file__).resolve().parents[1]
steps=[dict(step='mkdir',path='/wordpress/wp-content/plugins/wpl-business')]
with zipfile.ZipFile(root/'examples/wpl-business.zip') as files:
    for name in files.namelist():
        steps.append(dict(step='writeFile',path='/wordpress/wp-content/plugins/'+name,data=files.read(name).decode()))
steps.append(dict(step='runPHP',code="""<?php
require '/wordpress/wp-load.php';
require_once ABSPATH.'wp-admin/includes/admin.php';
wp_set_current_user(1);
$r=activate_plugin('wpl-business/wpl-business.php');
if(is_wp_error($r))throw new Exception($r->get_error_message());
"""))
steps.append(dict(step='runPHP',code="""<?php
require '/wordpress/wp-load.php';
require_once ABSPATH.'wp-admin/includes/admin.php';
file_put_contents('/report/business',PHP_VERSION.' '.get_bloginfo('version').PHP_EOL);
function check_wpl($k,$ok){file_put_contents('/report/business',($ok?'PASS ':'FAIL ').$k.PHP_EOL,FILE_APPEND);}
wp_set_current_user(1);
check_wpl('B1-01 register',post_type_exists('wpl_product') && taxonomy_exists('wpl_series'));
function sample_product($tag){
 $id=wp_insert_post(['post_type'=>'wpl_product','post_title'=>'Vista '.$tag,'post_excerpt'=>'Vista finish','post_content'=>'[wpl_breadcrumbs] [wpl_specs]','post_status'=>'publish']);
 $_POST=['wpl_specs_token'=>wp_create_nonce('wpl_specs_'.$id),'wpl_spec'=>['sku'=>'CO-02','section'=>'7-hole'],'wpl_market'=>$tag,'wpl_group'=>'vista','wpl_region_token'=>wp_create_nonce('wpl_region_'.$id)];
 wp_update_post(['ID'=>$id,'post_title'=>'Vista '.$tag]);
 $_POST=[];
 wp_set_object_terms($id,'decking','wpl_series');
 return $id;
}
$a=sample_product('en-US');$b=sample_product('en-AU');
check_wpl('B1-02 SKU',get_post_meta($a,'_wpl_sku',true)==='CO-02');
check_wpl('B5-01 region',get_post_meta($a,'_wpl_market',true)==='en-US');
check_wpl('B5-02 translations',count(wpl_versions($a))===2 && wpl_versions($b)['en-US']===$a);
wp_set_current_user(0);
query_posts(['post_type'=>'wpl_product','p'=>$a]);the_post();
$c=do_shortcode('[wpl_catalog series="decking" market="en-US"]');
check_wpl('B1-03 filter',str_contains($c,'Vista en-US') && !str_contains($c,'en-AU'));
check_wpl('B1-04 spec',str_contains(do_shortcode('[wpl_specs]'),'CO-02'));
check_wpl('B2-01 form',str_contains(do_shortcode('[wpl_enquiry]'),'wpl_enquire'));
check_wpl('B4-01 consent',str_contains(do_shortcode('[wpl_tracking]'),'data-wpl-consent'));
check_wpl('B5-04 switch',str_contains(do_shortcode('[wpl_regions]'),'Australia'));
ob_start();do_action('wp_head');$h=ob_get_clean();
check_wpl('B3-01 meta',str_contains($h,'name="description"') && substr_count($h,'rel="canonical"')===1);
foreach(['B3-02'=>'Organization','B3-03'=>'Product','B3-04'=>'BreadcrumbList'] as $k=>$v)check_wpl($k.' '.$v,str_contains($h,'"@type":"'.$v.'"'));
check_wpl('B5-03 hreflang',str_contains($h,'hreflang="en-US"') && str_contains($h,'hreflang="en-AU"'));
check_wpl('B3-05 sharing',str_contains($h,'property="og:title"') && str_contains($h,'name="twitter:card"'));
check_wpl('B3-06 graph',str_contains($h,'"@type":"WebPage"') && str_contains($h,'"mainEntity"') && str_contains($h,'"inLanguage":"en-US"') && str_contains($h,'#breadcrumb'));
check_wpl('B5-03 default',substr_count($h,'hreflang="x-default"')===1);
check_wpl('B6-06 guest',[]===wpl_benchmark([]));
check_wpl('B6-05 missing image',''===do_shortcode('[wpl_hero]'));
wp_set_current_user(1);
$_POST=['wpl_head_nonce'=>wp_create_nonce('wpl_head_'.$a),'wpl_title'=>'Vista Custom','wpl_description'=>'Test summary'];
do_action('save_post_wpl_product',$a);
$_POST=[];
check_wpl('B3-05 editor',str_contains(wp_get_document_title(),'Vista Custom') && 'Test summary'===wpl_summary($a));
add_filter('wpl_emit_seo','__return_false');
check_wpl('B3-05 conflict',!wpl_owns_head() && !str_contains(wp_get_document_title(),'Vista Custom'));
remove_filter('wpl_emit_seo','__return_false');
$rows=wpl_benchmark(['series'=>'decking','market'=>'en-US']);
check_wpl('B6-06 cache cycle',array_column($rows,'hit')===[false,true,true]);
check_wpl('B6-06 results',array_column($rows,'count')===[1,1,1] && isset($rows[0]['ms'],$rows[0]['queries']));
check_wpl('B6-06 invalid market',[]===wpl_benchmark(['market'=>'xx']));
$de=sample_product('de-DE');$pl=sample_product('pl-PL');
check_wpl('B5-06 four versions',count(wpl_versions($a))===4);
$before=get_num_queries();
$map=wpl_versions($de);
check_wpl('B5-06 request reuse',count($map)===4 && $before===get_num_queries());
update_post_meta($pl,'_wpl_market','de-DE');
check_wpl('B5-06 duplicate',wpl_versions($a)===[]);
update_post_meta($pl,'_wpl_market','pl-PL');
update_post_meta($pl,'_wpl_group','other');
check_wpl('B5-06 regroup',count(wpl_versions($a))===3 && !wpl_versions($pl));
query_posts(['post_type'=>'wpl_product','p'=>$de]);the_post();
check_wpl('B5-05 html',str_contains(get_language_attributes(),'lang="de-DE"'));
check_wpl('B5-05 form',str_contains(do_shortcode('[wpl_enquiry]'),'Anfrage senden') && str_contains(do_shortcode('[wpl_tracking]'),'Sitzungsanalyse'));
check_wpl('B5-05 navigation',str_contains(do_shortcode('[wpl_breadcrumbs]'),'Startseite') && str_contains(do_shortcode('[wpl_regions]'),'Kontakt'));
check_wpl('B5-05 polish',wpl_label('Send enquiry',$pl)==='Wyślij zapytanie');
add_filter('post_thumbnail_id',function(){return 99999;});
add_filter('post_thumbnail_html',function($html,$post,$thumb,$size,$attr){return '<img fetchpriority="'.$attr['fetchpriority'].'">';},10,5);
check_wpl('B6-05 one hero',str_contains(do_shortcode('[wpl_hero]'),'fetchpriority="high"') && ''===do_shortcode('[wpl_hero]'));
remove_all_filters('post_thumbnail_id');remove_all_filters('post_thumbnail_html');
wp_update_post(['ID'=>$de,'post_status'=>'draft']);
wp_update_post(['ID'=>$pl,'post_status'=>'draft']);
query_posts(['post_type'=>'wpl_product','p'=>$a]);the_post();
wp_set_current_user(0);
check_wpl('B5-06 restored',count(wpl_versions($a))===2);
$q=['post_type'=>'wpl_product','fields'=>'ids','post_status'=>'publish'];
$ids=apply_filters('wpl_catalog_ids',null,$q);
check_wpl('B6-01 cache',is_array($ids) && in_array($a,$ids) && $ids===apply_filters('wpl_catalog_ids',null,$q));
$rev=get_option('wpl_revision');
wp_update_post(['ID'=>$b,'post_status'=>'draft']);
check_wpl('B6-02 refresh',get_option('wpl_revision')!==$rev && !in_array($b,apply_filters('wpl_catalog_ids',null,$q)));
check_wpl('B5-02 draft',empty(wpl_versions($a)));
add_filter('pre_wp_mail','__return_false',999);
add_filter('wp_doing_ajax','__return_true');
add_filter('wp_die_ajax_handler',static function(){return static function(){throw new RuntimeException('done');};});
function submit_wpl($id,$email,$extra=[]){
 $_REQUEST=$_POST=['product'=>(string)$id,'proof'=>wp_create_nonce('wpl_lead_'.$id),'email'=>$email,'details'=>'demo','intent'=>'quote','agree'=>'yes']+$extra;
 ob_start();
 try{do_action('wp_ajax_nopriv_wpl_enquire');}catch(RuntimeException $e){if($e->getMessage()!=='done')throw $e;}
 return json_decode(ob_get_clean(),true);
}
check_wpl('B2-02 invalid',submit_wpl($a,'bad')['success']===false);
$saved=submit_wpl($a,'qa@example.org');
check_wpl('B2-02 saved',$saved['success']===true);
check_wpl('B2-02 duplicate',submit_wpl($a,'qa@example.org')['success']===false);
wp_set_current_user(1);
$records=get_posts(['post_type'=>'wpl_lead','post_status'=>'private']);
check_wpl('B2-03 failed mail retained',count($records)===1 && get_post_meta($records[0]->ID,'_wpl_mail',true)==='failed');
wp_set_current_user(0);
do_action('wpl_daily_review');
check_wpl('B6-03 review',get_option('wpl_review')['unconfirmed']===1 && wp_next_scheduled('wpl_daily_review'));
wp_set_current_user(1);set_current_screen('dashboard');
ob_start();do_action('admin_notices');$html=ob_get_clean();
check_wpl('B6-04 dashboard',str_contains($html,'邮件通知待核查'));
check_wpl('B2-03 stored event',wp_is_uuid($saved['data']['event_id']) && $saved['data']['event_id']===get_post_meta($records[0]->ID,'_wpl_event',true));
wp_set_current_user(0);
$block=function($v,$id,$key){return $key==='_wpl_email'?false:$v;};
add_filter('add_post_metadata',$block,10,3);
$mails=0;
add_filter('pre_wp_mail',function($v)use(&$mails){$mails++;return false;},9999);
$bad=submit_wpl($a,'retry@example.org');
remove_filter('add_post_metadata',$block,10);
check_wpl('B2-03 partial rollback',!$bad['success'] && !isset($bad['data']['event_id']) && $mails===0 && (int)wp_count_posts('wpl_lead')->private===1);
$key='guard_wpl_once_'.wp_hash(wp_json_encode([$a,'retry@example.org','quote','demo']));
add_option($key,'busy','',false);
check_wpl('B2-02 busy',!submit_wpl($a,'retry@example.org')['success'] && $mails===0);
delete_option($key);
check_wpl('B2-02 retry',submit_wpl($a,'retry@example.org')['success'] && $mails===1);
$tag='[wpl_catalog series="decking"]';
$before=do_shortcode($tag);
wp_remove_object_terms($a,'decking','wpl_series');
check_wpl('B6-02 removal',str_contains($before,'Vista en-US') && !str_contains(do_shortcode($tag),'Vista en-US'));
check_wpl('B1-03 bad market',!str_contains(do_shortcode('[wpl_catalog market="0"]'),'Vista'));
wp_set_current_user(1);
$lead=$records[0]->ID;
check_wpl('B2-05 new',get_post_meta($lead,'_wpl_stage',true)==='new');
check_wpl('B2-06 disabled',!wpl_crm_enabled() && !wp_next_scheduled('wpl_crm_send',[$lead]));
check_wpl('B4-06 opt out',[]===wpl_attribution(['first_utm_source'=>'facebook']));
check_wpl('B4-06 reject invalid',!isset(wpl_attribution(['analytics'=>'yes','last_utm_source'=>['evil']])['_wpl_last_utm_source']));
$_POST=['wpl_work_nonce'=>'invalid','wpl_stage'=>'won'];
do_action('save_post_wpl_lead',$lead);
check_wpl('B2-05 bad nonce',get_post_meta($lead,'_wpl_stage',true)==='new');
$_POST=['wpl_work_nonce'=>wp_create_nonce('wpl_work_'.$lead),'wpl_stage'=>'quoted','wpl_owner'=>'QA','wpl_due'=>'2027-02-30','wpl_note'=>'demo'];
do_action('save_post_wpl_lead',$lead);
check_wpl('B2-05 bad date',get_post_meta($lead,'_wpl_stage',true)==='new');
$_POST['wpl_due']='2027-02-15';
do_action('save_post_wpl_lead',$lead);
check_wpl('B2-05 update',get_post_meta($lead,'_wpl_owner',true)==='QA' && get_post_meta($lead,'_wpl_stage',true)==='quoted' && get_post_meta($lead,'_wpl_due',true)==='2027-02-15');
check_wpl('B2-05 timeline',str_contains(get_post_meta($lead,'_wpl_history',true),'demo'));
wp_set_current_user(0);
$_POST=['wpl_stage'=>'won','wpl_work_nonce'=>wp_create_nonce('wpl_work_'.$lead)];
do_action('save_post_wpl_lead',$lead);
check_wpl('B2-05 guest denied',get_post_meta($lead,'_wpl_stage',true)==='quoted');
define('WPL_CRM_URL','https://example.org/qa');
define('WPL_CRM_TOKEN','fixture');
wpl_queue_lead($lead);
check_wpl('B2-06 no permission',!wp_next_scheduled('wpl_crm_send',[$lead]));
$ok=submit_wpl($a,'crm@example.org',['crm'=>'yes','analytics'=>'yes','first_utm_source'=>'facebook','last_utm_source'=>'google','last_utm_campaign'=>'dealer','first_utm_medium'=>'invalid']);
wp_set_current_user(1);
$latest=get_posts(['post_type'=>'wpl_lead','post_status'=>'private','orderby'=>'ID','order'=>'DESC'])[0]->ID;
check_wpl('B4-06 first last',$ok['success'] && str_contains(wpl_sources($latest),'facebook') && str_contains(wpl_sources($latest),'google') && !str_contains(wpl_sources($latest),'invalid'));
check_wpl('B2-06 queued',wp_next_scheduled('wpl_crm_send',[$latest]) && get_post_meta($latest,'_wpl_sync',true)==='queued');
$calls=[];$http=503;
add_filter('pre_http_request',function($pre,$args,$url)use(&$calls,&$http){$calls[]=$args;return ['response'=>['code'=>$http]];},10,3);
function deliver_wpl($id){wp_clear_scheduled_hook('wpl_crm_send',[$id]);wpl_crm_send($id);}
deliver_wpl($latest);
check_wpl('B2-06 temporary failure',wp_next_scheduled('wpl_crm_send',[$latest]) && count($calls)===1);
$http=200;deliver_wpl($latest);
check_wpl('B2-06 accepted',get_post_meta($latest,'_wpl_sync',true)==='accepted' && $calls[0]['headers']['Idempotency-Key']===$calls[1]['headers']['Idempotency-Key']);
$packet=json_decode($calls[0]['body'],true);
check_wpl('B2-06 mapping',$packet['first_utm_source']==='facebook' && $packet['event']===$ok['data']['event_id'] && !isset($packet['note']));
wpl_crm_send($latest);
check_wpl('B2-06 skip accepted',count($calls)===2);
$http=400;wpl_queue_lead($latest);deliver_wpl($latest);
check_wpl('B2-06 permanent failure',get_post_meta($latest,'_wpl_sync',true)==='failed' && !wp_next_scheduled('wpl_crm_send',[$latest]));
$http=429;wpl_queue_lead($latest);deliver_wpl($latest);deliver_wpl($latest);deliver_wpl($latest);
check_wpl('B2-06 bounded retries',get_post_meta($latest,'_wpl_sync',true)==='failed' && (int)get_post_meta($latest,'_wpl_tries',true)===3);
wpl_queue_lead($latest);
deactivate_plugins('wpl-business/wpl-business.php');
check_wpl('plugin cleanup',!wp_next_scheduled('wpl_crm_send',[$latest]) && !wp_next_scheduled('wpl_daily_review') && !get_option('wpl_review'));
"""))
Path('business.json').write_text(json.dumps(dict(steps=steps)),encoding='utf8')
