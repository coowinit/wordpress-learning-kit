import json,pathlib
s=pathlib.Path(__file__).resolve().parents[1]/'snippets'
codes={p.stem:p.read_text(encoding='utf-8') for p in sorted(s.glob('*/*.php'))}
plugin='<?php\n'+ '\n'.join(codes[k][5:] for k in '10-04 01-05 01-06 04-01 04-02 05-01 06-01 06-04 09-01 09-02 09-03 09-05 10-02 11-02 11-06 13-05 13-06 15-05 15-06 17-04 18-01 18-02 18-06 07-01 07-02 07-03 10-03 13-02 13-04 16-01 16-03 16-04 16-05 20-04 20-05 20-06'.split())
php="""<?php
require '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/admin.php';
function expect_result($label, $ok) {file_put_contents('/report/results',($ok?'PASS ':'FAIL ').$label."\\n",FILE_APPEND);}
file_put_contents('/report/results',PHP_VERSION.' '.get_bloginfo('version')."\\n");
expect_result('13-04 CPT',post_type_exists('contact_submission'));
expect_result('10-03 pattern',WP_Block_Patterns_Registry::get_instance()->is_registered('mysite/hero-simple'));
wp_set_current_user(0);
expect_result('13-04 private',!current_user_can(get_post_type_object('contact_submission')->cap->read_private_posts));
$_SERVER['REQUEST_METHOD']='POST';
$_POST=[];
expect_result('13-02 nonce',mysite_process_contact()->get_error_data()===403);
$_POST=['mysite_contact_nonce'=>wp_create_nonce('mysite_contact_form'),'name'=>'Test','email'=>'invalid','message'=>'test'];
expect_result('13-02 email',mysite_process_contact()->get_error_data()===400);
$_POST['email']='test@example.org';
$_POST['message']=[];
expect_result('13-02 bad message',mysite_process_contact()->get_error_data()===400);
$_POST['message']=wp_slash("O'Brien");
$block=function($value,$id,$key){return $key==='_email'?false:$value;};
add_filter('add_post_metadata',$block,10,3);
expect_result('13-02 partial write rejected',is_wp_error(mysite_process_contact()));
remove_filter('add_post_metadata',$block,10);
foreach([false,true] as $ok){
 add_filter('pre_wp_mail',function()use($ok){return $ok;},9999);
 $id=mysite_process_contact();
 expect_result('13-04 saved '.$id,get_post_status($id)==='private' && get_post_field('post_content',$id)==="O'Brien" && get_post_meta($id,'_email',true)==='test@example.org');
 expect_result('13-02 mail '.$id,get_post_meta($id,'_notification',true)===($ok?'accepted':'failed'));
}
function phone_update($phone){$r=new WP_REST_Request('POST','/mysite/v1/settings');$r->set_param('phone',$phone);return rest_do_request($r)->get_status();}
expect_result('16-03 products',rest_do_request('/mysite/v1/products')->get_status()===200);
expect_result('16-04 guest',phone_update('12345')===401);
wp_set_current_user(1);
expect_result('16-05 invalid',phone_update('bad')===400);
expect_result('16-04 admin',phone_update('+61 12345')===200 && get_option('mysite_phone')==='+61 12345');
expect_result('16-05 same',phone_update('+61 12345')===200);
mysite_schedule_daily_task();
expect_result('20-04 cron',!!wp_next_scheduled('mysite_daily_cleanup'));
mysite_clear_scheduled_tasks();
expect_result('20-05 clear',!wp_next_scheduled('mysite_daily_cleanup'));
ob_start();mysite_render_product_card();$card=ob_get_clean();
expect_result('01-05 badge',strpos($card,'New')!==false && strpos($card,'New')<strpos($card,'Product Title'));
expect_result('01-06 CTA',mysite_get_cta_text()==='Get a Free Quote');
expect_result('04-01 project',post_type_exists('project'));
expect_result('04-02 taxonomy',is_object_in_taxonomy('project','project_type'));
expect_result('05-01 sizes',in_array('hero-banner',get_intermediate_image_sizes()) && in_array('product-card',get_intermediate_image_sizes()));
expect_result('06-01 menu',isset(get_registered_nav_menus()['mobile']));
expect_result('06-04 footer',is_registered_sidebar('footer-1'));
expect_result('07-01 menu',has_action('admin_menu','mysite_add_admin_menu')!==false);
mysite_register_settings();
expect_result('07-02 option',isset(get_registered_settings()['mysite_phone']));
ob_start();mysite_render_settings_page();$form=ob_get_clean();
expect_result('07-03 form',str_contains($form,'mysite_settings_group') && str_contains($form,'mysite_phone'));
expect_result('09-01 button',str_contains(do_shortcode('[mysite_button text="Check"]'),'>Check</a>'));
expect_result('09-02 notice',str_contains(do_shortcode('[mysite_notice]Hello[/mysite_notice]'),'notice-info'));
expect_result('09-03 card',str_contains(do_shortcode('[mysite_contact_card]'),'info@example.com'));
expect_result('09-05 posts',str_contains(do_shortcode('[mysite_latest_posts]'),'latest-posts'));
expect_result('10-02 style',WP_Block_Styles_Registry::get_instance()->is_registered('core/button','outline-dark'));
expect_result('11-02 quote',str_contains(do_shortcode('[mysite_quote_box]'),'Request a Quote'));
expect_result('11-06 tel',str_contains(do_shortcode('[mysite_phone]'),'tel:+6112345'));
expect_result('13-05 recipient',!mysite_send_html_notification('bad','test') && mysite_send_html_notification('a@example.org','test'));
expect_result('13-06 reply',!mysite_send_quote_notification('bad','test') && mysite_send_quote_notification('a@example.org','test'));
ob_start();mysite_user_profile_field(wp_get_current_user());$field=ob_get_clean();
expect_result('15-05 field',str_contains($field,'mysite_department_nonce'));
$_POST=['department'=>'Testing'];
mysite_save_user_profile_field(1);
expect_result('15-06 reject',get_user_meta(1,'department',true)!=='Testing');
$_POST['mysite_department_nonce']=wp_create_nonce('mysite_department_1');
mysite_save_user_profile_field(1);
expect_result('15-06 save',get_user_meta(1,'department',true)==='Testing');
ob_start();mysite_organization_schema();$data=ob_get_clean();
expect_result('17-04 schema',json_decode(strip_tags($data),true)['@type']==='Organization');
$id=wp_insert_post(['post_type'=>'post','post_status'=>'publish','post_title'=>'QA']);
update_post_meta($id,'_featured','1');
$featured=mysite_get_featured_posts_cached();
expect_result('18-01 cache',in_array($id,wp_list_pluck($featured,'ID')) && get_transient(mysite_featured_key())!==false);
wp_update_post(['ID'=>$id,'post_title'=>'Changed']);
expect_result('18-02 invalidate',get_transient(mysite_featured_key())===false);
delete_post_meta($id,'_featured');
expect_result('18-02 meta delete',!in_array($id,wp_list_pluck(mysite_get_featured_posts_cached(),'ID')));
update_post_meta($id,'_featured','1');
expect_result('18-02 meta add',in_array($id,wp_list_pluck(mysite_get_featured_posts_cached(),'ID')));
update_post_meta($id,'_featured','0');
expect_result('18-02 meta update',!in_array($id,wp_list_pluck(mysite_get_featured_posts_cached(),'ID')));
$ctx=new WP_Block_Editor_Context(['post'=>get_post($id)]);
expect_result('10-04 deny',false===mysite_allowed_blocks(false,$ctx));
expect_result('10-04 intersect',['core/image']===mysite_allowed_blocks(['core/html','core/image'],$ctx));
expect_result('10-04 nested',!array_diff(['core/buttons','core/button','core/column','core/columns'],mysite_allowed_blocks(true,$ctx)));
$ctx->name='core/edit-site';
expect_result('10-04 site',true===mysite_allowed_blocks(true,$ctx));
expect_result('01-06 custom',mysite_change_cta_text('Custom')==='Custom');
expect_result('18-06 heartbeat',apply_filters('heartbeat_settings',[])['interval']===60);
"""
steps=[dict(step='writeFile',path='/wordpress/wp-content/mu-plugins/testlib.php',data=plugin),dict(step='runPHP',code=php)]
open('bp.json','w').write(json.dumps(dict(steps=steps)))
