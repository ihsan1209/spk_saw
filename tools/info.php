<?php
echo php_ini_loaded_file();
echo "<br>";
echo extension_loaded('mysqli') ? 'mysqli aktif' : 'mysqli tidak aktif';