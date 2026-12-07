@extends('backend.layout')
@section('backend_content')

<section class="p-4 my-3 bg-light shadow">
    <div class="row ">
        <div class="col-lg-6">
            <h4 class="mb-0">Category</h4>

            <form action="" method="post">
                @csrf
                <label for="category_name">Category Name: </label>
                <input type="text" placeholder="category name" class="form-control p-3 my-3" name="category_name">
                <button class="btn btn-primary" type="submit">Submit</button>
            </form>
        </div>
        <div class="col-lg-6">
            <h4 class="mb-0">Create a new sub Category</h4>
            <form action="" method="post">
                @csrf
                <label for="category_name">Category Name: </label>
                <select name="" id="" class="form-control my-2 p-3">
                    <option value="" selected disabled>--select a category --</option>

                    @foreach ($categoris as $category)
                    <option value="" selected disabled>new</option>

                    @endforeach
                </select>
                <input type="text" placeholder="sub category name" class="form-control p-3 my-3"
                    name="sub_category_name">
                <button class="btn btn-primary" type="submit">Submit</button>
            </form>
        </div>
    </div>
</section>

@endsection