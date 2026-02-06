<?php

declare(strict_types=1);

namespace App\Models;

use App\Model;
use Generator;

class Ticket extends Model
{
    /**
     * @return Generator
     */
    public function all(): Generator
    {
        $stmt = $this->db->query(
            'SELECT id, title, content FROM tickets'
        );

        return $this->fetchLazy($stmt);
    }

    /**
     * Seed tickets table with 20,000 realistic dummy records.
     *
     * @return void
     */
    public function seed(): void
    {
        $pdo = $this->db; // assume PDO instance available
        $allowedUsers = [1,2,3,4,5,6,7,8,10,12];

        $titles = [
            "Unable to login to the dashboard",
            "Payment transaction failed but amount deducted",
            "Error while generating monthly report",
            "Application crashes on file upload",
            "Email notifications are not being sent",
            "Profile update not reflecting changes",
            "Slow response when loading analytics page",
            "Incorrect invoice generated for customer",
            "Permission denied while accessing module",
            "Data mismatch in exported CSV report",
            "Session expires too quickly",
            "File attachment not saving in ticket",
            "Search functionality returning incorrect results",
            "System throwing 500 error intermittently",
            "Unable to reset password using email link",
            "Dashboard widgets not loading properly",
            "Error while integrating third-party API",
            "Duplicate records created after form submission",
            "Timezone difference causing wrong timestamps",
            "UI layout breaking on mobile devices"
        ];

        $paragraphs = [
            "The issue started occurring after the recent deployment. Users are reporting inconsistent behavior while accessing the module.",
            "Steps to reproduce the problem are clearly mentioned and the error appears consistently across multiple browsers.",
            "We have verified that this is not a caching issue and have already cleared sessions and cookies multiple times.",
            "This problem is affecting day-to-day operations and requires immediate attention from the development team.",
            "Logs indicate an exception being thrown, but the stack trace does not clearly point to the root cause.",
            "The issue seems to be related to incorrect validation or database constraints not being handled properly.",
            "Multiple users have confirmed the same behavior from different locations and networks.",
            "This appears to be a regression introduced in the latest version of the application.",
            "The functionality was working perfectly before the last update was rolled out.",
            "Kindly investigate and provide a fix at the earliest convenience."
        ];

        $totalRecords = 20000;
        $batchSize = 1000;

        for ($i = 0; $i < $totalRecords; $i += $batchSize) {

            $values = [];
            $params = [];

            for ($j = 0; $j < $batchSize; $j++) {

                $title = $titles[array_rand($titles)];

                // build meaningful content with 3 random paragraphs
                shuffle($paragraphs);
                $content = implode("\n\n", array_slice($paragraphs, 0, 3));

                $userId = $allowedUsers[array_rand($allowedUsers)];

                // 70% chance to have template_id
                $templateId = (rand(1, 100) <= 70) ? rand(1, 5) : null;

                $values[] = "(?, ?, ?, ?)";
                $params[] = $title;
                $params[] = $content;
                $params[] = $userId;
                $params[] = $templateId;
            }

            $sql = "INSERT INTO tickets (title, content, user_id, template_id)
                VALUES " . implode(',', $values);

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        }
    }

}