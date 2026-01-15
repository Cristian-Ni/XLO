<?php

require('config.php');

$_messages = [];

function get_judete():array
{
    return [
    "Alba",
    "Arad",
    "Argeș",
    "Bacău",
    "Bihor",
    "Bistrița-Năsăud",
    "Botoșani",
    "Brăila",
    "Brașov",
    "Bucuresti",
    "Buzău",
    "Călărași",
    "Caraș-Severin",
    "Cluj",
    "Constanța",
    "Covasna",
    "Dambovița",
    "Dolj",
    "Galați",
    "Giurgiu",
    "Gorj",
    "Harghita",
    "Hunedoara",
    "Ialomița",
    "Iași",
    "Ilfov",
    "Maramureș",
    "Mehedinți",
    "Mureș",
    "Neamț",
    "Olt",
    "Prahova",
    "Sălaj",
    "Satu Mare",
    "Sibiu",
    "Suceava",
    "Teleorman",
    "Timiș",
    "Tulcea",
    "Valcea",
    "Vaslui",
    "Vrancea"];
}

function get_valuta():array
{
    return ["USD", "EUR", "LEI"];
}

function get_id():int
{
    return $_SESSION['user_id'];
}

/**
 * Create MySQL connection using PDO and connection info from config.
 * @return PDO
 */
function create_db_connection()
{
    $dsn = 'mysql:host=' . DB_HOST . '; dbname=' . DB_NAME . '; charset=utf8';
    $opt = [
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_ERRMODE          => PDO::ERRMODE_EXCEPTION,
        PDO::MYSQL_ATTR_FOUND_ROWS => true
    ];
    return new PDO($dsn, DB_USER, DB_PASS, $opt);
}

/**
 * Perform database query.
 * Example:
 * ```
 * $db = create_db_connection();
 * $query = "SELECT * FROM `announcements` WHERE id IN (?, ?)";
 * $values = [1, 2];
 * $r = query($db, $query, $values);
 * ```
 * @param PDO    $db     reference to database connection
 * @param string $query  query string
 * @param array  $values values to populate the query with
 * @return mixed
 * @see #create_db_connection
 */
function query(PDO $db, string $query, array $values):mixed
{
    try 
    {
        $statement = $db->prepare($query);
        $result    = $statement->execute($values);

        switch(strtolower(substr($query, 0, strpos($query, ' '))))
			{
				case 'select': return $statement->fetchAll(PDO::FETCH_ASSOC);
				case 'insert': return $db->lastInsertId();
				case 'update': return $statement->rowCount();
				case 'delete': return $statement->rowCount();
				default:       return $result;
			}
    } 
    catch (Exception $err) 
    {
        echo $err;
        //print_r($db->errorInfo());

        add_message("Eroare în baza de date, $query", 'error');
        return null;
    }
}

/**
 * Get the routing info. Returns the following info:
 * - method: GET/POST
 * - route: path elements (separated by '/')
 * - request parameters.
 * @return array associative array containing method, route, params
 */
function get_route()
{
    $path = filter_var($_SERVER['REQUEST_URI'], FILTER_SANITIZE_URL);
    $method = $_SERVER['REQUEST_METHOD'];

    $parts = explode('?', $path);
    $parts = explode('/', $parts[0]);

    return [
        'method' => strtolower($method),
        'route'  => array_slice($parts, 1),
        'params' => $_REQUEST
    ];
}

function redirect($path)
{
    header("Location: $path", true, 301);
}

function is_logged_in():bool
{
    if (!isset($_SESSION['is_logged_in']))
        return false;

    return ($_SESSION['is_logged_in']) == true;
}

function is_admin():bool
{
    if (!isset($_SESSION['is_admin']))
    return false;

    return $_SESSION['is_admin'] == true;
}

function is_post():bool
{
    return (get_route()['method'] == 'post');
}

function redirect_if_not_logged_in()
{
    if (!is_logged_in())
        {
            redirect('/login');
            exit();
        }
}

function add_message($text, $type)
{
    global $_messages;
    $_messages[] = ['text' => $text, 'type' => $type];    
}

function output_messages()
{
    global $_messages;
    foreach ($_messages as $message)
    {
        echo '<div class="message ' . $message['type'] . '">' . $message['text'] . '</div>';
    }
}

/**
 * Escape & echo the specified $_REQUEST variable, empty string if not defined.
 * @param mixed $name varible name, e.g. $_REQUEST['myvar']
 * @return void
 */
function out_var($name)
{
    global $data;

    if (isset($data[$name]))
        echo htmlentities($data[$name]);
    if (isset($_REQUEST[$name]))
        echo htmlentities($_REQUEST[$name]);
    else
        echo '';
}

/**
 * Check whether the specified email address is already registered.
 * @param string $mail email address to check
 * @return bool true if the email exists in the database
 */
function email_exists(string $email):bool
{
    global $db;

    $q = 'SELECT COUNT(*) AS num FROM accounts WHERE email = ?';
    $result = query($db, $q, [$email]);

    if ($result == null)
        throw new Exception('Eroare baza date');

    return $result[0]['num'] !== 0;
}

function do_login($params):bool
{
    global $db;
    $success = false;
    if ($params['username'] == ADMIN_USER && $params['password'] == ADMIN_PASS)
    {
        $success = true;
        $_SESSION['is_logged_in'] = true;
        $_SESSION['is_admin']     = true;
        $_SESSION['user_id']      = -1;
        $_SESSION['user_name']    = 'Administrator';
    }
    else
    {
        $q = 'SELECT * FROM `accounts` WHERE `email` = ? AND `password` = ?';
        $v = [$params['username'], $params['password']];
        $r = query($db, $q, $v);
        if (count($r) != 1)
            return false;
        
        $success = true;
        $_SESSION['is_logged_in'] = true;
        $row = $r[0];
        $_SESSION['is_admin']  = $row['role_admin'];
        $_SESSION['user_id']   = $row['id'];
        $_SESSION['user_name'] = $row['firstname'];

        $q = "UPDATE `account` SET `last_login` = CURRENT_TIMESTAMP() WHERE `id` = ?";
        $v = [$row['id']];
        query($db, $q, $v);
    }

    return $success;
}

function do_logout()
{
    $_SESSION['is_logged_in'] = false;
    session_unset();
}

function do_register($params):bool
{
    global $db;

    $email = filter_var($params['email'], FILTER_VALIDATE_EMAIL);
    if ($email == false)
    {
        add_message('Această adresă de email nu este validă', 'error');
        return false;
    }

    if ($email == ADMIN_USER || email_exists($email))
    {
        add_message('Această adresă de email este deja înregistrată', 'error');
        return false;
    }

    $password1 = $params['password1'];
    $password2 = $params['password2'];
    if ($password1 != $password2)
    {
        add_message('Parolele trebuie să coincidă', 'error');
        return false;
    }

    if (strlen($password1) < 6)
    {
        add_message('Parola trebuie să aibă cel puțin 6 caractere', 'error');
        return false;
    }

    $surname = filter_var($params['surname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if ($surname == false || strlen($surname) < 1 || strlen($surname) > 20)
    {
        add_message('Numele de familie este obligatoriu, max 20 litere', 'error');
        return false;
    }
   
    $firstname = filter_var($params['firstname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if ($firstname == false || strlen($firstname) < 1 || strlen($firstname) > 20)
    {
        add_message('Prenumele este obligatoriu, max 20 litere', 'error');
        return false;
    }

    $adr_street = filter_var($params['adr_street'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if ($adr_street == false || strlen($adr_street) < 1 || strlen($adr_street) > 50)
    {
        add_message('Strada este obligatorie', 'error');
        return false;
    }

    $adr_num = filter_var($params['adr_num'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if ($adr_num == false || strlen($adr_num) < 1 || strlen($adr_num) > 5)
    {
        add_message('Numărul locuinței este obligatoriu, max 5 caractere', 'error');
        return false;
    }

    $adr_floor = filter_var($params['adr_floor'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if (strlen($adr_floor) > 3)
    {
        add_message('Etajul poate avea max 3 caractere', 'error');
        return false;
    }

    $adr_staircase = filter_var($params['adr_staircase'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if (strlen($adr_staircase) > 2)
    {
        add_message('Scara poate avea max 2 caractere', 'error');
        return false;
    }

    $adr_loc = filter_var($params['adr_loc'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if ($adr_loc == false || strlen($adr_loc) < 1 || strlen($adr_loc) > 30)
    {
        add_message('Localitatea este obligatorie', 'error');
        return false;
    }

    $adr_region = filter_var($params['adr_region'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if ($adr_region == false || strlen($adr_region) < 1 || strlen($adr_region) > 30)
    {
        add_message('Județul este obligatoriu', 'error');
        return false;
    }

    // $adr_country = filter_var($params['adr_country'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    // if ($adr_country == false || strlen($adr_country) < 1 || strlen($adr_country) > 2)
    // {
    //     add_message('Țara este obligatorie', 'error');
    //     return false;
    // }

    $telephone = filter_var($params['telephone'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if ($telephone == false || strlen($telephone) < 1 || strlen($telephone) > 10)
    {
        add_message('Numărul de telefon este obligatoriu, max 10 caractere', 'error');
        return false;
    }
 
    $q = 'INSERT INTO accounts (`email`, `password`, `surname`, `firstname`, `adr_street`, `adr_num`, `adr_floor`, `adr_staircase`, `adr_loc`, `adr_region`, `telephone`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
    $v = [$email, $password1, $surname, $firstname, $adr_street, $adr_num, $adr_floor, $adr_staircase, $adr_loc, $adr_region, $telephone];

    return query($db, $q, $v) != null;
}

function do_posting($params):bool
{
    global $db;
    $titlu = filter_var($params['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if ($titlu == false || strlen($titlu) < 1 || strlen($titlu) > 20)
    {
        add_message('Titlul este obligatoriu, max 20 litere', 'error');
        return false;
    } 
    $descriere = filter_var($params['description']);
    if ($descriere == false || strlen($descriere) < 1)
    {
        add_message('Descrierea este obligatorie', 'error');
        return false;
    }
    $pret = filter_var($params['price']);
    if ($pret == false || strlen($pret) < 1)
    {
        add_message('Prețul este obligatoriu, max 7 cifre', 'error');
        return false;
    }
    $valuta = filter_var($params['currency'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if ($valuta == false || strlen($valuta) < 1 || strlen($valuta) > 4)
    {
        add_message('prețul este obligatoriu', 'error');
        return false;
    }
    $account_id = get_id();

    $q = 'INSERT INTO announcements (`title`, `account_id`, `description`, `price`, `currency`, `expires_at`) 
               VALUES               (?,        ?,             ?,             ?,       ?,           DATE_ADD(NOW(), INTERVAL 30 DAY))';
    $v = [$titlu, $account_id, $descriere, $pret, $valuta];

    return query($db, $q, $v);
}

/**
 * Query the posts and return the results in an array. A fulltext search is performed and results
 * are sorted by match score (calculated by MySQL). Minimum price, maximum price, and currency are
 * optional, but they must be specified together.
 * @param string      $keywords        search keywords for fulltext search in database
 * @param bool        $sort_by_date    if true, sort by post date, descending, otherwise sort by score, descending
 * @param int         $page_num        page number of results
 * @param int         $page_size       number of results per page
 * @param int|null    $category        optional, search category
 * @param string|null $region          optional, region
 * @param int|null    $price_min       optional, minimum price
 * @param int|null    $price_max       optional, maximum price
 * @param string|null $currency        optional, currency
 * @param int|null    $account_id      optional, account id of the user who posted
 * @param bool        $include_expired optional, include expired posts
 * @return array|null
 */
function search(string $keywords, 
                bool $sort_by_date=false,
                int $page_num=0, 
                int $page_size=10, 
                int $category=NULL, 
                string $region=NULL, 
                int $price_min=NULL, 
                int $price_max=NULL, 
                string $currency=NULL, 
                int $account_id=NULL, 
                bool $include_expired=false):array|null
{
    global $db;

    $q = "SELECT DISTINCT announcements.id, 
                 announcements.created_at,
                 announcements.expires_at,
                 announcements.price,
                 announcements.currency,
                 announcements.title,
                 announcements.description,
                 accounts.firstname,
                 accounts.surname,
                 accounts.telephone,
                 accounts.adr_region, 
                 MATCH (title, description) AGAINST (? IN NATURAL LANGUAGE MODE WITH QUERY EXPANSION) as score 
            FROM announcements INNER JOIN accounts                 ON announcements.account_id = accounts.id 
                               INNER JOIN categories_announcements ON announcements.id = categories_announcements.announcement_id
                               INNER JOIN categories               ON categories_announcements.category_id = categories.id";

        // $q = "SELECT announcements.id, 
        // announcements.created_at,
        // announcements.expires_at,
        // announcements.price,
        // announcements.currency,
        // announcements.title,
        // announcements.description,
        // accounts.firstname,
        // accounts.surname,
        // accounts.telephone,
        // accounts.adr_region, 
        // categories_announcements.category_id,
        // categories.name as category_name,
        // MATCH (title, description) AGAINST (? IN NATURAL LANGUAGE MODE WITH QUERY EXPANSION) as score 
        // FROM announcements INNER JOIN accounts                 ON announcements.account_id = accounts.id 
        //             INNER JOIN categories_announcements ON announcements.id = categories_announcements.announcement_id
        //             INNER JOIN categories               ON categories_announcements.category_id = categories.id";

    $v = [$keywords];

    $conditions = [];

    if (!$include_expired)
    {
        $conditions[] = "(status='A') AND (expires_at > NOW())";
    }

    if (!is_null($category))
    {
        $conditions[] =  "(categories.id = ?)";
        $v[] = $category;
    }
        
    if (!is_null($price_min) && !is_null($price_max) && !is_null($currency))
    {
        $conditions[] = "((price BETWEEN ? AND ?) AND (currency = ?))";
        $v[] = $price_min;
        $v[] = $price_max;
        $v[] = $currency;
    }
              
    if (!is_null($region))
    {
        $conditions[] = "(adr_region = ?)"; 
         $v[] = $region;
    }
        
    if (!is_null($account_id))
    {
        $conditions[] = "(account_id = ?)";
        $v[] = $account_id;
    }
        
    if (count($conditions) > 0)
    {
        $q .= ' WHERE ' . implode(' AND ', $conditions);
    }

    $sort_field = ($sort_by_date) ? 'created_at' : 'score';
    $q .= " ORDER BY $sort_field DESC LIMIT ?, ?";
    $v[] = $page_num;
    $v[] = $page_size;

    $r = query($db, $q, $v);

    // echo '<pre>';
    // print_r($q);
    // print_r($v);
    // print_r($r);
    // echo '</pre>';

    return $r;
}

function add_category($params):bool
{
    global $db;
    $name = filter_var($params['t_cat_or_tag'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $type = $params['r_cat_or_tag'];
    if ($name == false || strlen($name) < 1 || strlen($name) > 50)
    {
        add_message('Numele tg-ului sau categoriei este obligatoriu, max 50 litere', 'error');
        return false;
    }
      $q = 'INSERT INTO categories (`name`, `type`)
               VALUES               (?,        ?)';
        $v = [$name, $type];
        return query($db, $q, $v);
}
?>

