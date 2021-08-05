<?php
//読み込みたいRSS FeedのURL
$RSSpath = "http://rssblog.ameba.jp/alpha-clean-system/rss20.xml";
 
$XML = simplexml_load_file($RSSpath);
$return_html = "<ul>";
$entry_date = "";
$i = 0;
$limit = 24;//文字数制限

foreach($XML->channel->item as $entry) {
    if($i >= 2) { //表示したい件数 2件
        break;
    }else{
        $title = $entry->title; //【記事タイトル】
        
        //文字数カット
        if(mb_strlen($title) > $limit) { 
        $title = mb_substr($title,0,$limit);
        $title= $title. ". . . ";
        } else {
        $title= $title;
        }
        
        
        $entry_date = date('Y年m月d日', strtotime($entry->pubDate)); //【投稿日】
        $link = $entry->link; //【記事リンク】
 
        //出力する html
        $return_html.='<li><p class="date">'. $entry_date.'</p>&nbsp;<a href="'.$link.'" target="_blank"  class="link">'. $title.'</a>
                                </li>';
        $i++;
    }
}
$return_html .= "</ul>";
echo $return_html;
?>
