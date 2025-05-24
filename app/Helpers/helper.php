<?php

use App\Models\Category;

	function getCategories(){
		return Category::with('sub_categories')->orderBy('name','ASC')->get();
	}


?>