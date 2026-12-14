<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class Product extends Model
{
    use HasFactory;


    /**
     * Skip the heavy longtext columns (description/remarks) when a plain
     * product list/dropdown is needed.
     */
    public function scopeLite($query)
    {
        return $query->select([
            'id','supplier_id','type_id','category_id','sub_category_id','brand_id','color_id','size_id','unit_id',
            'fragrance_id','product_code','hs_code','article_no','product_name','product_slug','country_Of_origin',
            'product_thickness','pack_size','purchase_price','profit_percent','wholesale_price','sales_price',
            'credit_sales_price','minimum_alert_quantity','is_taxable','tax_rate','is_vatable','vat_rate',
            'product_image1','product_image2','order','is_purchaseable','is_saleable','is_produceable',
            'is_consumable','is_serviceable','status','created_at','updated_at',
        ]);
    }

    public function category(){
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }
    public function subCategory(){
        return $this->belongsTo(ProductSubCategory::class, 'sub_category_id');
    }
    public function brand(){
        return $this->belongsTo(ProductBrand::class, 'brand_id');
    }
    public function color(){
        return $this->belongsTo(ProductColor::class, 'color_id');
    }
    public function size(){
        return $this->belongsTo(ProductSize::class, 'size_id');
    }
    public function unit(){
        return $this->belongsTo(ProductUnit::class, 'unit_id');
    }
    
    public function productStock(){
        return $this->hasMany(Stock::class, 'product_id');
    }

    public function productions()
    {
        return $this->hasMany(Production::class);
    }

    // public function productionDetails()
    // {
    //     return $this->hasManyThrough(
    //         ProductionBillOfMatrial::class,
    //         Production::class,
    //         'product_id', // Foreign key on the Production table...
    //         'production_id', // Foreign key on the ProductionBillOfMatrial table...
    //         'id', // Local key on the projects table...
    //         'id' // Local key on the environments table...
    //     );
    // }
    
    protected $guarded = ['id', 'created_at', 'updated_at'];
}
