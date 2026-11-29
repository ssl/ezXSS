<?php
abstract class Model
{
    protected static $table;
    protected static $primaryKey = 'id';

    /**
     * Start a new query.
     *
     * @return QueryBuilder
     */
    public static function query()
    {
        return new QueryBuilder(static::$table, static::$primaryKey);
    }

    /**
     * Find all records.
     */
    public static function all()
    {
        return self::query()->get();
    }

    /**
     * Find a record by primary key.
     *
     * @param int $id
     */
    public static function find($id)
    {
        return self::query()->where(static::$primaryKey, $id)->first();
    }

    /**
     * Create a new record.
     *
     * @param array $data
     * @return array
     */
    public static function create($data)
    {
        return self::query()->insert($data);
    }

    /**
     * Update a record by primary key.
     *
     * @param int $id
     * @param array $data
     * @return array
     */
    public static function update($id, $data)
    {
        return self::query()->where(static::$primaryKey, $id)->update($data);
    }

    /**
     * Delete a record by primary key.
     *
     * @param int $id
     */
    public static function delete($id)
    {
        return self::query()->where(static::$primaryKey, $id)->delete();
    }

    /**
     * Find one record by a specific field.
     *
     * @param string $field
     * @param string $value
     */
    public static function findBy($field, $value)
    {
        return self::query()->where($field, $value)->first();
    }

    /**
     * Translate a database constraint error into a friendly message.
     *
     * @param string $exception
     * @return string
     */
    public static function parseConstraintError($exception)
    {
        if (self::isConstraintError($exception, 1062, '1062 Duplicate entry')) {
            return 'This record already exists.';
        }

        if (self::isConstraintError($exception, 1452, '1452 Cannot add or update a child row')) {
            return 'This record does not exist.';
        }

        return $exception->getMessage();
    }

    /**
     * Whether an exception is the given SQL constraint violation (by errno and message fragment).
     *
     * @param Throwable $exception
     * @param int $errno
     * @param string $fragment
     * @return bool
     */
    private static function isConstraintError($exception, $errno, $fragment)
    {
        return $exception instanceof PDOException
            && ($exception->getCode() == 23000
                || (isset($exception->errorInfo) && $exception->errorInfo[1] == $errno))
            && strpos($exception->getMessage(), $fragment) !== false;
    }

    /**
     * Validate identifiers, operators and clause fragments before they touch SQL.
     *
     * @param string $value
     * @param string $type
     * @throws InvalidArgumentException
     */
    public static function isSafe($value, $type = 'identifier')
    {
        switch ($type) {
            case 'identifier':
                if (!preg_match('/^[a-zA-Z0-9_\-\.]+$/', $value)) {
                    throw new InvalidArgumentException('Invalid identifier');
                }
                break;
            case 'extended':
                if (!preg_match('/^[a-zA-Z0-9_\-\.,\s*]+$/', $value)) {
                    throw new InvalidArgumentException('Invalid extended');
                }
                break;
            case 'operator':
                if (!in_array($value, array('=', '!=', '<', '>', '<=', '>=', 'LIKE', 'NOT LIKE', 'IN', 'NOT IN', 'IS NULL', 'IS NOT NULL'), true)) {
                    throw new InvalidArgumentException('Invalid operator');
                }
                break;
            case 'type':
                if (!in_array($value, array('INNER', 'LEFT', 'RIGHT'), true)) {
                    throw new InvalidArgumentException('Invalid join type');
                }
                break;
            case 'direction':
                if (!in_array($value, array('ASC', 'DESC'), true)) {
                    throw new InvalidArgumentException('Invalid direction');
                }
                break;
            default:
                throw new InvalidArgumentException('Invalid type');
        }
    }

    /**
     * A comma-separated list of $count bound-parameter placeholders for an IN clause.
     *
     * @param int $count
     * @return string
     */
    protected static function placeholders($count)
    {
        return implode(', ', array_fill(0, (int) $count, '?'));
    }
}
