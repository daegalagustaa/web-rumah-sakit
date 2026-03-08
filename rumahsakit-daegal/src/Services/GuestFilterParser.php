<?php

namespace App\Services;

/**
 * Class GuestFilterParser
 * Mem-parse filter pencarian tamu dari query string.
 *
 * Poin h: simulasi overloading via __call() magic method.
 * Setiap nama field dapat dipanggil sebagai method filterByNama(),
 * filterByNik(), filterByStatus(), dst.
 *
 * @package App\Services
 */
class GuestFilterParser
{
    /** @var array<string, mixed> Filter aktif */
    private array $filters = [];

    /**
     * Simulasi overloading: filterBy{Field}($value).
     * Contoh: $parser->filterByNama('Budi') → $filters['nama'] = 'Budi'
     *
     * Poin h: overloading via __call magic method.
     *
     * @param string $name      Nama method (e.g. filterByNama)
     * @param array  $arguments Argumen method
     * @return static
     */
    public function __call(string $name, array $arguments): static
    {
        // d: percabangan if untuk validasi prefix
        if (str_starts_with($name, 'filterBy')) {
            $field                = lcfirst(substr($name, 8)); // hapus "filterBy"
            $this->filters[$field] = $arguments[0] ?? null;
        }

        return $this;
    }

    /**
     * Kembalikan semua filter aktif sebagai array.
     *
     * @return array<string, mixed>
     */
    public function getFilters(): array
    {
        // f: kembalikan array filter
        return $this->filters;
    }

    /**
     * Bangun klausa WHERE dari filter aktif.
     *
     * @return string SQL WHERE clause (tanpa kata kunci WHERE)
     */
    public function buildWhereClause(): string
    {
        $conditions = [];

        // d: pengulangan foreach untuk iterasi filter
        foreach ($this->filters as $field => $value) {
            if ($value !== null && $value !== '') {
                $conditions[] = "{$field} LIKE :{$field}";
            }
        }

        return implode(' AND ', $conditions);
    }

    /**
     * Kembalikan binding parameters untuk PDO.
     *
     * @return array<string, string>
     */
    public function getBindings(): array
    {
        $bindings = [];

        // d: foreach + if untuk membangun binding
        foreach ($this->filters as $field => $value) {
            if ($value !== null && $value !== '') {
                $bindings[":{$field}"] = "%{$value}%";
            }
        }

        return $bindings;
    }
}
