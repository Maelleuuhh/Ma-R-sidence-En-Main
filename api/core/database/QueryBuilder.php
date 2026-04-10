<?php

namespace core/database/QueryBuilder;

/*
Exemple d'utilisation:

    $query = QueryBuilder::select('id', 'username', 'email')
        ->from('users', 'u')
        ->where('u.active = :active', ['active' => 1])
        ->where('u.role = :role', ['role' => 'admin'])
        ->orderBy('u.created_at', 'DESC')
        ->limit(10);

*/

class QueryBuilder
{
    private $fields = ["*"];
    private $from;
    private $where = [];
    private $params = [];
    private $order = [];
    private $limit;

    // SQL Keys
    public static function select(string ...$fields): self
    {
        $instance = new self();
        if (!empty($fields)) {
            $instance->fields = $fields;
        }
        return $instance;
    }

    public function from(string $table, string $alias = null): self
    {
        $this->from = $alias ? "$table AS $alias" : $table;
        return $this;
    }

    public function where(string $condition, array $params = []): self
    {
        $this->where[] = $condition;
        $this->params = array_merge($this->params, $params);
        return $this;
    }

    public function orderBy(string $field, string $direction = "ASC"): self
    {
        $this->order[] = "$field $direction";
        return $this;
    }

    public function limit(int $limit, int $offset = 0): self
    {
        $this->limit = $offset > 0 ? "$offset, $limit" : (string) $limit;
        return $this;
    }

    // Methods
    public function getSQL(): string
    {
        $sql = "SELECT " . implode(", ", $this->fields);
        $sql .= " FROM " . $this->from;

        if (!empty($this->where)) {
            $sql .= " WHERE " . implode(" AND ", $this->where);
        }

        if (!empty($this->order)) {
            $sql .= " ORDER BY " . implode(", ", $this->order);
        }

        if ($this->limit) {
            $sql .= " LIMIT " . $this->limit;
        }

        return $sql;
    }

    public function getParams(): array
    {
        return $this->params;
    }
}

?>
