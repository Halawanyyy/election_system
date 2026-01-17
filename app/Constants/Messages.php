<?php

namespace App\Constants;

class Messages
{
    const DATA_RETRIEVED_SUCCESS = 'تم إستعادة البيانات بنجاح';
    const DATA_RETRIEVE_ERROR = 'حدث خطأ اثناء إستعادة البيانات';
    const DATA_NOT_FOUND='لم يتم العثور  على البيانات';
    const USER_CREATED_SUCCESS = 'تم إنشاء المستخدم بنجاح';
    const USER_CREATE_ERROR = 'حدث خطأ أثناء إنشاء المستخدم';
    const VOTE_CREATE_ERROR = 'حدث خطأ أثناء إضافة التصويت';
    const VOTE_CREATED_SUCCESS = 'تم إضافة التصويت بنجاح';
    const VOTE_CHECKER = 'لقد قمت بالتصوبت من قبل';
    const USER_UPDATED_SUCCESS='تم تعديل بيانات الشخص بنجاح';
    const USER_UPDATE_ERROR ='حدث خطأ أثناء تعديل بيانات الشخص';
    const USER_DELETED_SUCCESS = 'تم حذف بيانات الشخص بنجاح';
    const USER_DELETE_ERROR = 'حدث خطأ أثناء حذف بيانات الشخص ';
    const LAGNA_CREATED_SUCCESS = 'تم إنشاء اللجنه بنجاح';
    const LAGNA_CREATE_ERROR = 'حدث خطأ أثناء إنشاء اللجنه';

    const LAGNA_UPDATED_SUCCESS = 'تم تعديل بيانات اللجنه بنجاح';
    const LAGNA_UPDATE_ERROR = 'حدث خطأ أثناء تعديل بيانات اللجنه ';

    const LAGNA_DELETE_ERROR = 'لا يمكن حذف اللجنه لوجود مرشحين بها';
    const LAGNA_DELETE_SUCCESS = 'تم حذف اللجنه بنجاح';
}
