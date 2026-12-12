<?php

namespace App\Helpers;

use App\Exceptions\InternalServerError;
use App\Exceptions\NotFound;
use App\Exceptions\UnprocessableEntity;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class Repository
{
    public Model $model;
    public string $name;

    private static array $softDeletes = [];

    public static function hasSoftDeletes(string $table): bool
    {
        if (!array_key_exists($table, self::$softDeletes)) {
            self::$softDeletes[$table] = Schema::hasColumn($table, 'deleted_at');
        }
        return self::$softDeletes[$table];
    }

    public function __construct(Model $model, ?string $name = null)
    {
        if (!$model instanceof Model) {
            throw new InternalServerError(static::class . ' must be given a valid Model instance.');
        }
        $this->model = $model;
        $this->name = $name ?? $model->getTable();
    }

    public function validate(array &$data, array $rules, array $messages = [], ?string $namePrefix = null): array|\Throwable|RedirectResponse
    {
        $rules = $rules ?? $this->model?->$rules ?? [];
        $validator = Validator::make($data, $rules, $messages);

        if ($validator->fails()) {
            $errors = collect($validator->errors()->messages())
                ->mapWithKeys(fn($msg, $key) => ["{$namePrefix}{$key}" => $msg])
                ->all();

            if (request()->wantsJson()) {
                throw new UnprocessableEntity($errors);
            } else {
                throw new ValidationException($validator);
            }
        }

        return $this->filterDataByRules($data, $rules);
    }

    private function filterDataByRules(array &$data, array $rules): array
    {
        $flatData = Arr::dot($data);

        $allowedKeys = collect(array_keys($rules))
            ->flatMap(function ($ruleKey) use ($flatData) {
                $flatKeys = array_keys($flatData);

                if (!str_contains($ruleKey, '*')) {
                    if (array_key_exists($ruleKey, $flatData)) return [$ruleKey];

                    // ruleKey is a parent (e.g. "address" covering "address.city")
                    return preg_grep("/^{$ruleKey}\./", $flatKeys) ? $flatKeys : [];
                }

                // Wildcard rule (e.g. "items.*.name")
                $pattern = '/^' . str_replace(['.', '*'], ['\.', '[^.]+'], $ruleKey) . '$/';
                return array_filter($flatKeys, fn($k) => preg_match($pattern, $k));
            })
            ->unique()
            ->all();

        $result = [];
        foreach (array_intersect_key($flatData, array_flip($allowedKeys)) as $key => $value) {
            Arr::set($result, $key, $value);
        }

        return $result;
    }

    public function getAll(): Collection
    {
        return $this->model->get();
    }

    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    public function update(mixed $model, array $data): Model
    {
        $model->update($data);
        return $model;
    }

    public function delete(mixed $model): bool
    {
        return $model->delete();
    }

    public function getById(?string $id, bool $throwNotFound = true): Model|null|\Throwable|RedirectResponse
    {
        $model = $this->model->where('id', $id)->first();
        if (!$model && $throwNotFound) {
            if (request()->wantsJson()) {
                throw new NotFound($this->name);
            } else {
                throw new HttpException(404);
            }
        }
        return $model;
    }

    public function updateOrCreate(mixed $model, array $data): Model
    {
        if (!$model) {
            return $this->create($data);
        }
        return $this->update($model, $data);
    }

    public function updateById(?string $id, array $data, bool $throwNotFound = true): Model|null|\Throwable
    {
        $model = $this->getById($id, $throwNotFound);
        if (!$model) {
            return null;
        }
        $model->update($data);
        return $model;
    }

    public function deleteById(?string $id, bool $throwNotFound = true): bool|\Throwable
    {
        $model = $this->getById($id, $throwNotFound);
        if (!$model) {
            return 0;
        }
        return $model->delete();
    }
}
