<?php
require_once "connection.php";

class ModelUserRights {
    static public function mdlGetUserCredentials($table, $item, $value) {
        $stmt = (new Connection)->connect()->prepare(
            "SELECT * FROM $table WHERE $item = :item"
        );
        $stmt->bindParam(":item", $value, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    static public function mdlEnsureUserrightsSchema() {
        $db = (new Connection)->connect();
        try {
            $db->exec(
                "ALTER TABLE `userrights` \
                 MODIFY `userid` VARCHAR(10) NOT NULL, \
                 MODIFY `username` VARCHAR(100) NOT NULL, \
                 MODIFY `password` VARCHAR(255) NOT NULL"
            );
        } catch (PDOException $e) {
            // If the alter fails, let the calling code handle the failure.
            throw $e;
        }
    }

    static public function mdlRegisterUser($table, $data) {
        self::mdlEnsureUserrightsSchema();
        $stmt = (new Connection)->connect()->prepare(
            "INSERT INTO $table (userid, username, password) VALUES (:userid, :username, :password)"
        );
        $stmt->bindParam(":userid", $data["userid"], PDO::PARAM_STR);
        $stmt->bindParam(":username", $data["username"], PDO::PARAM_STR);
        $stmt->bindParam(":password", $data["password"], PDO::PARAM_STR);

        return $stmt->execute();
    }
}