<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarehouseLocation extends Model
{
    use HasFactory;

    protected $connection = 'tenant';

    protected $fillable = ['parent_id', 'name'];

    public function parent()
    {
        return $this->belongsTo(WarehouseLocation::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(WarehouseLocation::class, 'parent_id');
    }

    // Helper: Lấy toàn bộ cây dưới dạng danh sách lồng nhau
    public static function getTree()
    {
        $locations = self::all();

        $buildTree = function ($parentId = null) use (&$buildTree, $locations) {
            $branch = [];
            foreach ($locations as $location) {
                if ($location->parent_id == $parentId) {
                    $children = $buildTree($location->id);
                    $node = $location->toArray();
                    $node['children'] = $children;
                    $branch[] = $node;
                }
            }
            return $branch;
        };

        return $buildTree(null);
    }
}
