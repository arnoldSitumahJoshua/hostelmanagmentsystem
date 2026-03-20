<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Session;

class NotificationHelper
{
    /**
     * Set a success toast notification
     */
    public static function success($message, $title = 'Success!')
    {
        Session::flash('toast', [
            'type' => 'success',
            'title' => $title,
            'message' => $message
        ]);
    }

    /**
     * Set an error toast notification
     */
    public static function error($message, $title = 'Error!')
    {
        Session::flash('toast', [
            'type' => 'error',
            'title' => $title,
            'message' => $message
        ]);
    }

    /**
     * Set a warning toast notification
     */
    public static function warning($message, $title = 'Warning!')
    {
        Session::flash('toast', [
            'type' => 'warning',
            'title' => $title,
            'message' => $message
        ]);
    }

    /**
     * Set an info toast notification
     */
    public static function info($message, $title = 'Info')
    {
        Session::flash('toast', [
            'type' => 'info',
            'title' => $title,
            'message' => $message
        ]);
    }
    

    /**
     * Display toast notifications from session
     */
    public static function display()
    {
        if (Session::has('toast')) {
            $toast = Session::get('toast');
            $script = "toastr.{$toast['type']}('{$toast['message']}', '{$toast['title']}');";
            return $script;
        }

        if (Session::has('success')) {
            $message = Session::get('success');
            $script = "toastr.success('{$message}', 'Success!');";
            return $script;
        }

        if (Session::has('error')) {
            $message = Session::get('error');
            $script = "toastr.error('{$message}', 'Error!');";
            return $script;
        }

        return '';
    }
}
