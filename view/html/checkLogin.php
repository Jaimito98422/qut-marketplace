<?php

    if($_SESSION['login'] != true)
    {?>
        <script type="text/javascript">
        window.location.href = 'login.php';
        </script>
    }<?php

?>