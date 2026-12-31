<?php require_once __DIR__ . '/../php_compat.php';
require str_replace('enterprise', '', __DIR__) . "/config.php";
$GLOBALS['link'] = $link;

class Common
{
    private static $obj;

    public static function getInstance()
    {
        if (!isset(self::$obj)) {
            self::$obj = new Common();
        }
        return self::$obj;
    }

    function login($username, $password)
    {
        $username = $this->cleanInput($username);
        $password = $this->cleanInput($password);

        $sql = "SELECT * FROM tblsuper_admin WHERE email = '$username' and password='$password' limit 1";
        $result = mysql_query($sql);
        return mysql_fetch_assoc($result);
    }


    function cleanInput($data)
    {
        if (is_array($data)) {
            array_walk($data, function (&$value, $key) {
                $value = strip_tags(mysql_real_escape_string(gw_trim($value)));
            });
        } else {
            $data = strip_tags(mysql_real_escape_string(gw_trim($data)));
        }
        return $data;
    }

    function insertReturnId($table, $data)
    {

        $data = $this->cleanInput($data);
        $field_values = gw_implode(',', gw_array_keys($data));
        $data_values = gw_implode("','", gw_array_values($data));
        $sql = "INSERT INTO $table ($field_values)VALUES('$data_values')";
        $result = mysql_query($sql, $GLOBALS['link']);
        return mysql_insert_id();
    }

    function insert($table, $data)
    {
        $data = $this->cleanInput($data);
        $field_values = gw_implode(',', gw_array_keys($data));
        $data_values = gw_implode("','", gw_array_values($data));
        $sql = "INSERT INTO $table ($field_values)VALUES('$data_values')";
        return mysql_query($sql, $GLOBALS['link']);
    }

    function update($table, $data, $where)
    {
        $data = $this->cleanInput($data);
        $set = [];
        foreach ($data as $column => $val) {
            if (!empty($val)) {
                $set[] = "$column='$val'";
            }
        }
        $sql = "UPDATE $table SET " . gw_implode(', ', $set) . " $where";
        return mysql_query($sql, $GLOBALS['link']);
    }

    function delete($table, $value, $column = "id")
    {
        if (gettype($value) == "string") {
            $value = $this->cleanInput($value);
        }
        return mysql_query("delete From $table where $column='" . $value . "'");
    }

    function UpdateData($field, $table, $where)
    {
        $cols = array();

        foreach ($field as $key => $val) {
            if ($val != NULL) // check if value is not null then only add that colunm to array
            {
                $cols[] = "$key = '$val'";
            }
        }
        $sql = "UPDATE $table SET " . gw_implode(', ', $cols) . " $where";
        $result = mysql_query($sql, $GLOBALS['link']);
        return $result;
    }

    function getQuery($sql)
    {
        $data = [];
        $result = mysql_query($sql);
        while ($row = mysql_fetch_array($result)) {
            $data[] = $row;
        }
        return $data;
    }

    function getSingeRow($sql)
    {
        $result = mysql_query($sql);
        return mysql_fetch_assoc($result);
    }

    function getDataById($id, $table)
    {
        $sql = "SELECT * FROM $table WHERE id = '$id'";
        $result = mysql_query($sql);
        return mysql_fetch_assoc($result);
    }

    function getSettings()
    {
        $sql = "SELECT * FROM tbl_settings limit 1";
        $result = mysql_query($sql);
        return mysql_fetch_assoc($result);
    }

    function uploadFile($file, $target_dir)
    {
        if (!empty($file)) {
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $temp = gw_explode(".", $file["name"]);
            $filename = gw_round(microtime(true)) . '.' . gw_end($temp);
            $output_path = $target_dir . basename($filename);
            move_uploaded_file($file["tmp_name"], $output_path);
            //$this->compressImage($output_path, $output_path, 20);
            return $output_path;
        }
        return null;
    }

    function compressImage($currentPath, $newPath, $quality)
    {

        // Get image info
        $imgInfo = getimagesize($currentPath);
        $mime = $imgInfo['mime'];

        // Create a new image from file
        switch ($mime) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($currentPath);
                break;
            case 'image/png':
                $image = imagecreatefrompng($currentPath);
                break;
            case 'image/gif':
                $image = imagecreatefromgif($currentPath);
                break;
            case 'image/webp':
                $image = imagecreatefromwebp($currentPath);
                break;
        }

        if (!empty($image)) {
            // Save image
            imagejpeg($image, $newPath, $quality);
        }

        // Return compressed image
        return $newPath;
    }

    function validateDocument($file)
    {
        if (!empty($file)) {
            $supported = array(
                'pdf',
                'jpg',
                'jpeg',
                'png',
                'webp',
                'svg'
            );
            $src_file_name = $file["name"];
            $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION));
            if (gw_in_array($ext, $supported)) {
                if (gw_num($file['size']) > 1048576) {//1 MB (size is also in bytes)
                    return "Document should be less than 1MB";
                }
                return null;
            } else {
                return "Only " . gw_implode(',', $supported) . " files are allowed";
            }
        }
        return "Invalid Document";
    }

    function validatePdf($file)
    {
        if (!empty($file)) {
            $supported = array(
                'pdf'
            );
            $src_file_name = $file["name"];
            $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION));
            if (gw_in_array($ext, $supported)) {
                if (gw_num($file['size']) > 1048576) {//1 MB (size is also in bytes)
                    return "PDF should be less than 1MB";
                }
                return null;
            } else {
                return "Only PDF files are allowed";
            }
        }
        return "Invalid PDF";
    }

    function validateImage($file)
    {
        if (!empty($file)) {
            $supported_image = array(
                'jpg',
                'jpeg',
                'png',
                'webp',
                'svg'
            );
            $src_file_name = $file["name"];
            $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION));
            if (gw_in_array($ext, $supported_image)) {
                if (gw_num($file['size']) > 1048576) {//1 MB (size is also in bytes)
                    return "Images should be less than 1MB";
                }
                return null;
            } else {
                return "Only image files are allowed";
            }
        }
        return "Invalid Image";
    }

    function generatePassword($length = 9, $add_dashes = false, $available_sets = 'luds')
    {
        $sets = array();
        if (gw_strpos($available_sets, 'l') !== false)
            $sets[] = 'abcdefghjkmnpqrstuvwxyz';
        if (gw_strpos($available_sets, 'u') !== false)
            $sets[] = 'ABCDEFGHJKMNPQRSTUVWXYZ';
        if (gw_strpos($available_sets, 'd') !== false)
            $sets[] = '23456789';
        if (gw_strpos($available_sets, 's') !== false)
            $sets[] = '!@#$%&*?';

        $all = '';
        $password = '';
        foreach ($sets as $set) {
            $password .= $set[array_rand(str_split($set))];
            $all .= $set;
        }

        $all = str_split($all);
        for ($i = 0; gw_num($i) < gw_num($length) - gw_count($sets); $i++)
            $password .= $all[array_rand($all)];

        $password = str_shuffle($password);

        if (!$add_dashes)
            return $password;

        $dash_len = gw_floor(sqrt($length));
        $dash_str = '';
        while (gw_strlen($password) > gw_num($dash_len)) {
            $dash_str .= gw_substr($password, 0, $dash_len) . '-';
            $password = gw_substr($password, $dash_len);
        }
        $dash_str .= $password;
        return $dash_str;
    }
}

?>