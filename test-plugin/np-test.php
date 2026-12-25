<?php
/* Plugin Name: NP Test */
foreach(array('brand','pages','code','gallery') as $n){require __DIR__.'/'.$n.'-snippet.php';}
/* local test only */
add_action('init',function(){ if(isset($_GET['np_reset'])){ delete_transient(np_visitor_key('share')); foreach(get_posts(['post_type'=>'np_look','post_status'=>'any','numberposts'=>-1,'fields'=>'ids']) as $i){np_look_delete($i);} exit('reset'); } });
add_filter('pre_wp_mail','__return_true');
/* local test only: ?np_approve=1 publishes everything */
add_action('init',function(){ if(isset($_GET['np_approve'])){ foreach(get_posts(['post_type'=>'np_look','post_status'=>'pending','numberposts'=>-1,'fields'=>'ids']) as $i){wp_update_post(['ID'=>$i,'post_status'=>'publish']);} exit('approved'); } },20);
