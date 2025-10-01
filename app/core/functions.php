<?php
create_tables();

function query(string $query, array $data = [])
{
    $string = "mysql:host=" . DBHOST . ";dbname=" . DBNAME;
    $conn = new PDO($string, DBUSER, DBPASS);

    $stm = $conn->prepare($query);
    $stm->execute($data);

    $result = $stm->fetchAll(PDO::FETCH_ASSOC);

    if (is_array(($result)) && !empty($result)) {
        return $result;
    }
    //echo $query;
    return false;
}

function ins_query(string $query, array $data = [])
{
    $string = "mysql:host=" . DBHOST . ";dbname=" . DBNAME;
    $conn = new PDO($string, DBUSER, DBPASS);

    $stm = $conn->prepare($query);
    $stm->execute($data);
    $result = $conn->lastInsertId();

    if (!empty($result)) {
        return $result;
    }

    return false;
}

function query_row(string $query, array $data = [])
{
    $string = "mysql:host=" . DBHOST . ";dbname=" . DBNAME;
    //echo $string . "<br>";
    //echo DBPASS . "<br>";
    $conn = new PDO($string, DBUSER, DBPASS);
    //$conn = new mysqli(DBHOST, DBUSER, DBPASS);

    $stm = $conn->prepare($query);
    $stm->execute($data);
    //$conn->query($query);

    $result = $stm->fetchAll(PDO::FETCH_ASSOC);

    if (is_array(($result)) && !empty($result)) {
        return $result[0];
    }

    return false;
}

function remove_images_from_content($content, $folder = 'assets/images/posts/', $postid)
{
    //$folder = $folder . $postid . "/";
    $folder="assets/images/posts/" . $postid . "/";
	preg_match_all("/<img[^>]+/", $content, $matches);

	if(is_array($matches[0]) && count($matches[0]) > 0)
	{
		foreach ($matches[0] as $img) {

			if(!strstr($img, "data:"))
			{
				continue;
			}

			preg_match('/src="[^"]+/', $img, $match);
			$parts = explode("base64,", $match[0]);

			preg_match('/data-filename="[^"]+/', $img, $file_match);

			$filename = $folder.str_replace('data-filename="', "", $file_match[0]);

			file_put_contents($filename, base64_decode($parts[1]));
			$content = str_replace($match[0], 'src="'.$filename, $content);
		}
	}
    return $content;
}

function add_root_to_images($content)
{
	preg_match_all("/<img[^>]+/", $content, $matches);

	if(is_array($matches[0]) && count($matches[0]) > 0)
	{
		foreach ($matches[0] as $img) {

			preg_match('/src="[^"]+/', $img, $match);

			$new_img = str_replace('src="', 'src="' . ROOT . "/", $img);
            $content = str_replace($img, $new_img, $content);
		}
	}
    return $content;
}

function remove_root_from_content($content)
{
	$content = str_replace(ROOT, '', $content);
    return $content;
}

function old_value($key, $default = '')
{
    if (!empty($_POST[$key])) {
        return $_POST[$key];
    }
    return $default;
}

function old_checked($key, $default = '')
{
    if (!empty($_POST[$key])) {
        return ' checked';
    }
    return "";
}

function old_select($key, $value, $default = '')
{
    if (!empty($_POST[$key]) && $_POST[$key] == $value) {
        return ' selected';
    }
    if ($default == $value) {
        return ' selected';
    }
    return "";
}

function redirect($page)
{
    header('Location: ' . ROOT . "/" . $page);
    die;
}

function esc($str)
{
    return htmlspecialchars($str ?? '');
}

function authenticate($row)
{
    $_SESSION['user'] = $row[0]['id'];
    $_SESSION['username'] = $row[0]['username'];
    $_SESSION['role'] = $row[0]['role'];
}

function logged_in()
{
    if (!empty($_SESSION['user'])) {
        return true;
    }
    return false;
}

function str_to_url($url)
{
    $url = str_replace("'", "", $url);
    $url = preg_replace('~[^\\pL0-9_]+~u', '-', $url);
    $url = trim($url, "-");
    $url = iconv("utf-8", "us-ascii//TRANSLIT", $url);
    $url = strtolower($url);
    $url = preg_replace('~[^-a-z0-9_]+~', '', $url);

    return $url;
}

function get_image($file, $src = "user")
{
    $file = $file ?? '';

    if ($src = "post") {
        if (file_exists("../public/assets/images/posts/" . $file . "/" . $file . ".jpg")) {
            return  ROOT . "/assets/images/posts/" . $file . "/" . $file . ".jpg";
        }
        return  ROOT .  "/assets/images/users/no_image.jpg";
    } else if ($src = "user") {
        if (file_exists("../public/assets/images/users/" . $file . ".jpg")) {
            return  ROOT . "/assets/images/users/" . $file . ".jpg";
        }
        return  ROOT .  "/assets/images/users/no_image.jpg";
    }
}

function get_pagination_vars()
{
    // set pagination vars
    $page_number = $_GET['page'] ?? 1;
    $page_number = empty($page_number) ? 1 : (int)$page_number;
    $page_number = $page_number < 1 ? 1 : $page_number;

    $current_link = $_GET['url'] ?? 'home';
    $current_link = ROOT . "/" . $current_link;
    $query_string = "";

    foreach ($_GET as $key => $value) {
        if ($key != 'url') {
            $query_string .= '&' . $key . "=" . $value;
        }
    }

    if (!strstr($query_string, "page=")) {
        $query_string .= "&page=" . $page_number;
    }

    $query_string = trim($query_string, "&");
    $current_link .= "?" . $query_string;

    $current_link = preg_replace("/page=.*/", "page=" . ($page_number), $current_link);
    $next_link = preg_replace("/page=.*/", "page=" . ($page_number + 1), $current_link);
    $first_link = preg_replace("/page=.*/", "page=1", $current_link);
    $prev_page_number = $page_number < 2 ? 1 : $page_number - 1;
    $prev_link = preg_replace("/page=.*/", "page=" . ($prev_page_number), $current_link);

    $result = [
        'current_link' => $current_link,
        'next_link' => $next_link,
        'prev_link' => $prev_link,
        'first_link' => $first_link,
        'page_number' => $page_number
    ];

    return $result;
}

function resize_image($filename, $max_size = 500)
{
    //$filename = USER_IMGS . 25.jpg";

    if (file_exists($filename)) {
        $type = mime_content_type($filename);
        switch ($type) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($filename);
                break;
            case 'image/png':
                $image = imagecreatefrompng($filename);
                break;
            case 'image/gif':
                $image = imagecreatefromgif($filename);
                break;
            case 'image/webp':
                $image = imagecreatefromwebp($filename);
                break;
            default:
                return;
                break;
        }

        $src_width     = imagesx($image);
        $src_height = imagesy($image);

        if ($src_width > $src_height) {
            if ($src_width < $max_size) {
                $max_size = $src_width;
            }

            $dst_width     = $max_size;
            $dst_height = ($src_height / $src_width) * $max_size;
        } else {

            if ($src_height < $max_size) {
                $max_size = $src_height;
            }

            $dst_height = $max_size;
            $dst_width     = ($src_width / $src_height) * $max_size;
        }

        $dst_height = round($dst_height);
        $dst_width     = round($dst_width);

        $dst_image = imagecreatetruecolor($dst_width, $dst_height);
        imagecopyresampled($dst_image, $image, 0, 0, 0, 0, $dst_width, $dst_height, $src_width, $src_height);

        switch ($type) {
            case 'image/jpeg':
                imagejpeg($dst_image, $filename, 90);
                break;
            case 'image/png':
                imagepng($dst_image, $filename, 90);
                break;
            case 'image/gif':
                imagegif($dst_image, $filename, 90);
                break;
            case 'image/webp':
                imagewebp($dst_image, $filename, 90);
                break;
        }
    }
}

function create_tables()
{
    $string = "mysql:host=" . DBHOST . ";dbname=" . DBNAME;
    //echo $string . "<br>";
    //echo DBPASS . "<br>";
    $conn = new mysqli(DBHOST, DBUSER, DBPASS);

    $query = "use " . DBNAME;
    //$stm = $conn->prepare($query);
    //$stm->execute();
    $conn->query($query);

    $query = "create table if not exists blog_users(
        id int primary key auto_increment,
        username varchar(25) not null,
        email varchar(100) not null,
        password varchar(16) not null,
        image varchar(200) null,
        date datetime default current_timestamp,
        role varchar(10) not null,
        blank1 int null,
        blank2 int null,

        key username (username),
        key email (email)
    )";
    $stm = $conn->prepare($query);
    $stm->execute();

    $query = "create table if not exists blog_categories(
        id int primary key auto_increment,
        category varchar(50) not null,
        slug varchar(100) not null,
        disabled tinyint default 0,
        blank1 int null,
        blank2 int null,

        key slug (slug),
        key category (category)
    )";
    $stm = $conn->prepare($query);
    $stm->execute();

    $query = "create table if not exists blog_posts(
        id int primary key auto_increment,
        user_id int,
        category_id int,
        title varchar(100) not null,
        date datetime default current_timestamp,
        content text null,
        image varchar(200) null,
        thumbnail varchar(200) null,
        slug varchar(100) not null,
        blank1 int null,
        blank2 int null,

        key user_id (user_id),
        key category_id (category_id),
        key title (title),
        key slug (slug),
        key date (date)
    )";
    $stm = $conn->prepare($query);
    $stm->execute();

    $query = "create table if not exists blog_slider(
        id int primary key auto_increment,
        image_name varchar(50) not null,
        caption varchar(100) not null,
        blank1 int null,
        blank2 int null,

        key image_name (image_name)
    )";
    $stm = $conn->prepare($query);
    $stm->execute();
}
