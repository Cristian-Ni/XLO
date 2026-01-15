<?php

session_start();

$page_title = 'Title';
$page_desc  = 'Description';

require('functions.php');

$route_info = get_route();
$db = create_db_connection();
$rows = [];

require('parts/header.php');

switch($route_info['route'][0]) 
{
    // --------------------------------------------------------------------
    case '':
        $rows = search('', true);
        require('parts/search_results.php');
        break;

    // --------------------------------------------------------------------
    case 'login':
        $login_success = false;

        if (is_logged_in())
        {
            $login_success = true;
        }
        else
        if (is_post())
        {
            $login_success = do_login($route_info['params']);

            if (!$login_success)
                add_message('Email sau parolă incorectă', 'error');
        }

        if ($login_success)
        {
            redirect('/dashboard');
        }
        else
        { 
            require('parts/login_form.php');
        }

        break;

    // --------------------------------------------------------------------
    case 'logout':
        do_logout();
        redirect('/');
        break;
        
    // --------------------------------------------------------------------
    case 'cont-nou':
        if (is_logged_in()) 
        {
            redirect('/dashboard');
        }
        else
        if (is_post())
        {
            $register_result = do_register($route_info['params']);

            if (!$register_result)
                require('parts/registration_form.(php');
            else
                redirect('/login');
        }
        else
        {
            require('parts/registration_form.php');
        }
        
        break;

    // --------------------------------------------------------------------
    case 'dashboard':
        redirect_if_not_logged_in();

        if (is_admin())
        {
            require('parts/admin_dashboard.php');
        } 
        else
        {
            require('parts/user_dashboard.php');
        }

        break;

    // --------------------------------------------------------------------
    case 'anunt-nou';
    redirect_if_not_logged_in();

        if (is_post())
        {
            $posting_result = do_posting($route_info['params']);
            if(!$posting_result)
            {
                require('parts/offer_posting_form.php');
            } 
            else
            {
                redirect('/dashboard');
            }
        }
        else
        {
            require('parts/offer_posting_form.php');
        }

        break;

    // ----------------------------------------------------------------
    case 'search':

        $keywords = $route_info['params']['q'];
        $category = empty($route_info['params']['cat']) ? null : $route_info['params']['cat'];
        $region   = empty($route_info['params']['reg']) ? null : $route_info['params']['reg'];

        $rows = search($keywords, false, 0, 10, $category, $region);

        require('parts/search_results.php');

        break;

    //---------------------------------------------------------------------

    case 'adauga-categorie':
        redirect_if_not_logged_in();

        if (is_post())
        {
            $posting_result = add_category($route_info['params']);
            if(!$posting_result)
            {
                require('parts/create_tag_or_cat.php');
            } 
            else
            {
                redirect('/dashboard');
            }
        }
        else
        {
            require('parts/create_tag_or_cat.php');
        }

        
        break;

    //---------------------------------------------------------------------
    default:
        require('parts/404.php');
}

require('parts/footer.php');
?>

