<?php

/*
|------------------------------------------------------
| Helper Functions for Smart Course Registration System
|------------------------------------------------------
*/

/**
 * Check if selected courses have timetable conflicts
 *
 * @param mysqli $conn
 * @param array $course_ids
 * @return bool true if conflict exists, false otherwise
 */
function hasTimeConflict($conn, $course_ids)
{
    if(empty($course_ids)){
        return false;
    }

    $ids = implode(",", array_map('intval', $course_ids));

    $query = mysqli_query($conn, "
        SELECT t1.course_id AS c1, t2.course_id AS c2
        FROM timetable t1
        JOIN timetable t2 
            ON t1.day = t2.day
            AND t1.course_id < t2.course_id
            AND (
                (t1.start_time < t2.end_time AND t1.end_time > t2.start_time)
            )
        WHERE t1.course_id IN ($ids)
        AND t2.course_id IN ($ids)
    ");

    if(mysqli_num_rows($query) > 0){
        return true;
    }

    return false;
}


/**
 * Check if student already registered a course
 */
function isDuplicateRegistration($conn, $username, $course_id)
{
    $course_id = intval($course_id);

    $query = mysqli_query($conn, "
        SELECT * FROM registrations 
        WHERE username='$username' AND course_id='$course_id'
    ");

    return mysqli_num_rows($query) > 0;
}


/**
 * Register courses for a student
 */
function registerCourses($conn, $username, $course_ids)
{
    foreach($course_ids as $course_id){

        $course_id = intval($course_id);

        if(!isDuplicateRegistration($conn, $username, $course_id)){

            mysqli_query($conn, "
                INSERT INTO registrations (username, course_id)
                VALUES ('$username', '$course_id')
            ");
        }
    }

    return true;
}

?>