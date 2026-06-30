<?php

namespace App\Services;

use App\Models\Enrollment;
use App\Models\Course;
use App\Models\Customer;

class EnrollmentService
{
    /**
     * Enroll a customer into a course.
     */
    public static function enroll(int $customerId, int $courseId, ?string $courseCode = null, ?int $orderId = null): Enrollment
    {
        $course = Course::find($courseId);

        // Find existing enrollment
        $enrollment = Enrollment::where('customer_id', $customerId)
            ->where('course_id', $courseId)
            ->first();

        if ($enrollment) {
            // Update status if inactive/revoked
            if ($enrollment->status !== 'active') {
                $enrollment->update([
                    'status' => 'active',
                    'access_starts_at' => now(),
                ]);
            }
            return $enrollment;
        }

        // Create new enrollment
        return Enrollment::create([
            'customer_id' => $customerId,
            'course_id' => $courseId,
            'course_code' => $courseCode ?: ($course ? $course->code : null),
            'crm_order_id' => $orderId,
            'access_starts_at' => now(),
            'status' => 'active',
        ]);
    }
}
