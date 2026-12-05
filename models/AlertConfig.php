<?php
class AlertConfig extends Model
{
    protected static $table = 'alerts';
    protected static $primaryKey = 'id';

    /**
     * method name => Alert::METHOD_* id.
     */
    const METHODS = array(
        'mail'     => Alert::METHOD_MAIL,
        'telegram' => Alert::METHOD_TELEGRAM,
        'slack'    => Alert::METHOD_SLACK,
        'discord'  => Alert::METHOD_DISCORD,
    );

    /**
     * method id => method name (reverse of METHODS).
     *
     * @param int $methodId
     */
    public static function methodName($methodId)
    {
        $flip = array_flip(self::METHODS);
        return isset($flip[(int) $methodId]) ? $flip[(int) $methodId] : null;
    }

    /**
     * Fetch a single (user, method) row, or null when unset.
     *
     * @param int $userId
     * @param int $methodId
     */
    public static function getRow($userId, $methodId)
    {
        return self::query()
            ->where('user_id', (int) $userId)
            ->where('method_id', (int) $methodId)
            ->first() ?: null;
    }

    /**
     * Read a single field of a (user, method) row, with a default when unset.
     *
     * @param int $userId
     * @param int $methodId
     * @param string $field
     * @return string|bool
     */
    public static function getField($userId, $methodId, $field = 'value1')
    {
        $row = self::getRow($userId, $methodId);
        if (!$row) {
            return $field === 'enabled' ? false : '';
        }
        return isset($row[$field]) ? $row[$field] : ($field === 'enabled' ? false : '');
    }

    /**
     * Upsert a (user, method) alert destination.
     *
     * @param int $userId
     * @param int $methodId
     * @param bool $enabled
     * @param string $value1
     * @param string $value2
     * @return bool
     */
    public static function setRow($userId, $methodId, $enabled, $value1 = '', $value2 = '')
    {
        $data = array(
            'enabled' => $enabled ? 1 : 0,
            'value1'  => (string) $value1,
            'value2'  => (string) $value2,
        );

        $existing = self::getRow($userId, $methodId);
        if ($existing) {
            self::query()
                ->where('user_id', (int) $userId)
                ->where('method_id', (int) $methodId)
                ->update($data);
            return true;
        }

        try {
            $stmt = Database::getInstance()->prepare(
                'INSERT INTO `alerts` (`user_id`, `method_id`, `enabled`, `value1`, `value2`) VALUES (?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE `enabled` = VALUES(`enabled`), `value1` = VALUES(`value1`), `value2` = VALUES(`value2`)'
            );
            $stmt->execute(array((int) $userId, (int) $methodId, $data['enabled'], $data['value1'], $data['value2']));
        } catch (PDOException $e) {
            throw new InvalidArgumentException(Model::parseConstraintError($e));
        }
        return true;
    }

    /**
     * All enabled rows for a method, scoped to the owning user plus the global (user_id 0) rows.
     *
     * @param int $methodId
     * @param int $userId
     */
    public static function recipientsFor($methodId, $userId = 0)
    {
        $userId = (int) $userId;
        $rows = self::query()
            ->where('method_id', (int) $methodId)
            ->where('enabled', 1)
            ->orderBy('id', 'ASC')
            ->get();

        $ownerBlocked = false;
        if ($userId !== 0) {
            $owner = User::find($userId);
            $ownerBlocked = !$owner || User::isBanned($owner) || !Permissions::can($owner, 'report.view');
        }

        $out = array();
        foreach ($rows as $row) {
            $owner = (int) $row['user_id'];
            if ($owner === 0) {
                $out[] = $row;
            } elseif ($owner === $userId && !$ownerBlocked) {
                $out[] = $row;
            }
        }
        return $out;
    }

    /**
     * All enabled rows for a method owned exactly by the given user, without the global (user_id 0) rows.
     *
     * @param int $methodId
     * @param int $userId
     * @return array
     */
    public static function ownRecipientsFor($methodId, $userId)
    {
        $userId = (int) $userId;

        if ($userId !== 0) {
            $owner = User::find($userId);
            if ($owner && User::isBanned($owner)) {
                return array();
            }
        }

        return self::query()
            ->where('method_id', (int) $methodId)
            ->where('user_id', $userId)
            ->where('enabled', 1)
            ->orderBy('id', 'ASC')
            ->get();
    }
}
