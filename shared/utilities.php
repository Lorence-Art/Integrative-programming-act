<?php
class UtilitiesLdbt{
    public function getPagingLdbt($pageLdbt, $total_rowsLdbt, $records_per_pageLdbt, $page_urlLdbt){
        $paging_arrLdbt = array();
        $paging_arrLdbt["first"] = $pageLdbt > 1 ? "{$page_urlLdbt}page=1" : "";
        $total_pagesLdbt = ceil($total_rowsLdbt / $records_per_pageLdbt);
        
        $rangeLdbt = 2;
        $initial_numLdbt = $pageLdbt - $rangeLdbt;
        $condition_limit_numLdbt = ($pageLdbt + $rangeLdbt) + 1;
        
        $paging_arrLdbt['pages'] = array();
        $page_countLdbt = 0;
        
        for($x = $initial_numLdbt; $x < $condition_limit_numLdbt; $x++){
            if(($x > 0) && ($x <= $total_pagesLdbt)){
                $paging_arrLdbt['pages'][$page_countLdbt]["page"] = $x;
                $paging_arrLdbt['pages'][$page_countLdbt]["url"] = "{$page_urlLdbt}page={$x}";
                $paging_arrLdbt['pages'][$page_countLdbt]["current_page"] = $x == $pageLdbt ? "yes" : "no";
                $page_countLdbt++;
            }
        }
        
        $paging_arrLdbt["last"] = $pageLdbt < $total_pagesLdbt ? "{$page_urlLdbt}page={$total_pagesLdbt}" : "";
        return $paging_arrLdbt;
    }
}
?>