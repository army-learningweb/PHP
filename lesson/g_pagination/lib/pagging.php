 <?php
    function get_pagging($page, $num_page ,$url)
    {
        $str_pagging = '<ul class="pagination">';
        if($page > 1){
            $page_prev = $page - 1;
            $str_pagging .= "<li class='page-item'><a class='page-link bg-dark text-white border-success' href='$url=$page_prev'>Prev</a></li>";
        }
        for ($i = 1; $i <= $num_page; $i++) {
            if ($i == $page) {
                $str_pagging .= "<li class='page-item active'><a class='page-link bg-dark text-white border-success' href='$url=$i'>$i</a></li>";
            } else {
                $str_pagging .= "<li class='page-item'><a class='page-link bg-dark text-white border-success' href='$url=$i'>$i</a></li>";
            }
        }
        if($page < $num_page){
            $page_next = $page + 1;
            $str_pagging .= "<li class='page-item'><a class='page-link bg-dark text-white border-success' href='$url=$page_next'>Next</a></li>";
        }
        $str_pagging .= ' </ul>';

        return $str_pagging;
    }

    ?>
 
