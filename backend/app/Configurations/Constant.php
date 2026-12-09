<?php

namespace App\Configurations;

class Constant
{
    // ✅ Common HTTP Codes
    const SUCCESS_CODE = 200;
    const PARTIAL_SUCCESS_CODE = 207;
    const FAILED_CODE = 422;
    const CREATED_CODE = 201;
    const NOT_FOUND_CODE = 404;
    const SERVER_ERROR_CODE = 500;
    const BAD_REQUEST_CODE = 400;
    const ALREADY_EXISTS_CODE = 409;

    // ✅ Status Strings
    const STATUS_SUCCESS = 'success';
    const STATUS_ERROR = 'error';
    const STATUS_FAILED = 'failed';
    const STATUS_PARTIAL = 'partial';


    // ✅ Common Messages (you can extend these)
    const MESSAGE_SUCCESS = 'Operation completed successfully';
    const MESSAGE_FETCH_SUCCESS = ':model fetched successfully';
    const MESSAGE_CREATE_SUCCESS = ':model created successfully';
    const MESSAGE_CREATE_FAILED = 'Failed to create :model';
    const MESSAGE_UPDATE_SUCCESS = ':model updated successfully';
    const MESSAGE_UPDATE_FAILED = 'Failed to update :model';
    const MESSAGE_NOT_FOUND = ':model not found';
    const MESSAGE_DELETE_SUCCESS = ':model deleted successfully';
    const MESSAGE_DELETE_FAILED = 'Failed to delete :model';
    const MESSAGE_SERVER_ERROR = 'Internal Server Error';
    const MESSAGE_UNKNOWN_ERROR = 'Some thing went wrong.please contact system admin';

    const MESSAGE_FAILED = 'Operation failed';

}