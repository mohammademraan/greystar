@extends('admin.layout.master')

@section('title', 'Edit Order List')

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Orders List</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item active">Edit Orders List</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">

            @if (session('order_success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('order_success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <form action="{{ url('update-order-list/' . $order->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <!-- /.col (left) -->
                    <div class="col-md-8 offset-2">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Edit Orders List</h3>
                            </div>
                            <div class="card-body">
                                <!--Orders List -->
                                <div class="form-group">
                                    <label>Orders List </label>
                                    <div class="input-group" data-target-input="nearest">
                                        <input type="text" name="title" class="form-control"
                                            value="{{ $order->title }}" required />
                                    </div>
                                </div>
                                <!-- /.form group -->
                                <!--Price -->
                                <div class="form-group">
                                    <label>Price</label>
                                    <div class="input-group" data-target-input="nearest">
                                        <input type="text" name="price" placeholder="Add Price" class="form-control"
                                            value="{{ $order->price }}" required />
                                    </div>
                                </div>
                                <!-- /.form group -->
                                <!--Description -->
                                <div class="form-group">
                                    <label>Description</label>
                                    <div class="input-group" data-target-input="nearest">
                                        <input type="text" name="description" placeholder="Enter Short Description"
                                            class="form-control" value="{{ $order->description }}" />
                                    </div>
                                </div>
                                <!-- /.form group -->

                                <!-- Primary Image (Cover Photo) -->
                                <div class="form-group">
                                    <label>Primary Image (Main Cover Photo)</label>
                                    <div class="input-group">
                                        <input type="file" name="image" class="form-control" accept="image/*" />
                                    </div>
                                    @if ($order->image)
                                        <div class="mt-2">
                                            <p class="mb-1 text-muted" style="font-size: 13px;">Current Primary Image:</p>
                                            <img src="{{ asset('OrderImages/' . $order->image) }}" alt="Current Primary Image"
                                                width="180" height="130" style="object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                                        </div>
                                    @endif
                                </div>
                                <!-- /.form group -->

                                <!-- Additional Gallery Photos Upload -->
                                <div class="form-group">
                                    <label>Add More Gallery Photos (Multiple)</label>
                                    <div class="input-group">
                                        <input type="file" name="gallery_images[]" class="form-control" multiple accept="image/*" />
                                    </div>
                                    <small class="text-muted">Select multiple additional photos to add to the order_list_images table.</small>
                                </div>
                                <!-- /.form group -->

                                <!-- Current Gallery Photos List -->
                                @if ($order->images && $order->images->count() > 0)
                                    <div class="form-group">
                                        <label>Current Gallery Photos ({{ $order->images->count() }})</label>
                                        <div class="d-flex flex-wrap" style="gap: 12px;">
                                            @foreach ($order->images as $galleryImg)
                                                <div style="position: relative; width: 130px; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; padding: 4px; background: #fff; text-align: center; margin-right: 8px; margin-bottom: 8px;">
                                                    <img src="{{ asset('OrderImages/' . $galleryImg->image) }}" alt="Gallery Image" style="width: 100%; height: 90px; object-fit: cover; border-radius: 6px;">
                                                    <div class="mt-1">
                                                        <a href="{{ url('delete-order-image/' . $galleryImg->id) }}"
                                                           class="btn btn-xs btn-danger"
                                                           onclick="return confirm('Are you sure you want to delete this gallery photo?');"
                                                           style="font-size: 11px; padding: 2px 8px;">
                                                            <i class="fa fa-trash"></i> Delete
                                                        </a>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <!-- form Buttons -->
                                <div class="form-group mt-3">
                                    <input type="reset" class="btn btn-default" value="Reset" />
                                    <input type="submit" class="btn btn-danger" value="Update Orders List" />
                                </div>
                                <!-- /.form buttons -->

                            </div>
                            <!-- /.card -->

                        </div>
                        <!-- /.col (right) -->
                    </div>
                    <!-- /.row -->

                </div>
                <!-- /.container-fluid -->
            </form>
    </section>
    <!-- /.content -->

@endsection
