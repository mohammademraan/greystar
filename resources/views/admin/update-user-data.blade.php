@extends('admin.layout.master')

@section('title', 'Update Users Data')

@section('content')
 <!-- Content Header (Page header) -->
 <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Add Member</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item active">Update Member</li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">


      <div class="row">
        <!-- /.col (left) -->
        <div class="col-md-8 offset-2">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Member Data</h3>
            </div>
            <form action="{{ URL('update-members', $user->id) }}" method="post" enctype="multipart/form-data">
                @csrf
            <div class="card-body">
              <div class="form-group">
                <label for="member-profile-photo">Profile Photo</label>
                <div class="mb-2">
                  @if ($user->profile_photo_path)
                    <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="{{ $user->name }}'s profile photo" class="img-thumbnail" style="width: 96px; height: 96px; object-fit: cover;">
                  @else
                    <span class="text-muted">No profile photo uploaded.</span>
                  @endif
                </div>
                <input id="member-profile-photo" type="file" name="photo" accept=".jpg,.jpeg,.png" class="form-control-file">
                <small class="form-text text-muted">Leave blank to keep the current photo. JPG or PNG, up to 1 MB.</small>
                @error('photo')
                  <div class="text-danger">{{ $message }}</div>
                @enderror
              </div>
              <!-- Username -->
              <div class="form-group">
                <label>Username</label>
                  <div class="input-group" id="reservationdate">
                      <input type="text" name="username" value="{{ $user->username }}" class="form-control"/>

                  </div>
              </div>
              <div class="form-group">
                <label>Complete Name</label>
                  <div class="input-group" id="reservationdate">
                      <input type="text" name="name" value="{{ $user->name }}" class="form-control"/>

                  </div>
              </div>
              <div class="form-group">
                <label>ParentID</label>
                  <div class="input-group" id="parentID">
                    <input type="text" name="parentUser" value="{{ $user->parent_id }}" class="form-control"/>
                  </div>
              </div>
               <!--Phone Number -->
               <div class="form-group">
                <label>Phone Number</label>
                  <div class="input-group" id="phone">
                      <input type="text" name="phone" value="{{ $user->phone }}" class="form-control"/>
                  </div>
              </div>
              <!-- /.form group -->
               <!--Credibility -->
               <div class="form-group">
                <label>Credibility</label>
                  <div class="input-group" id="credibility">
                      <input type="text" name="credibility" value="{{ $user->credibility }}" class="form-control"/>
                  </div>
              </div>
              <!-- /.form group -->
               <!-- Password -->
               <div class="form-group">
                                <label>Password</label>
                                <div class="input-group" id="password">
                                    <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current password"/>
                                </div>
                            </div>

                            <!-- Wallet Password -->
                            <div class="form-group">
                                <label>Wallet Password</label>
                                <div class="input-group" id="wallet-password">
                                    <input type="password" name="wallet_password" class="form-control" placeholder="Leave blank to keep current wallet password"/>
                                </div>
                            </div>

                            <!-- Minimum Withdrawal -->
                            <div class="form-group">
                                <label>Minimum Withdrawal</label>
                                <div class="input-group" id="min-withdrawal">
                                    <input type="number" name="min_withdrawal" value="{{ $user->min_withdraw }}" class="form-control" min="0"/>
                                </div>
                            </div>

                            <!-- Maximum Withdrawal -->
                            <div class="form-group">
                                <label>Maximum Withdrawal</label>
                                <div class="input-group" id="max-withdrawal">
                                    <input type="number" name="max_withdrawal" value="{{ $user->max_withdraw }}" class="form-control" min="0"/>
                                </div>
                            </div>
                            <!-- Users Status -->
                            <div class="form-group">
                                <label>User Status</label>
                                <div class="input-group" id="user-status">
                                    <select name="user_status" class="form-control">
                                        <option value="active" {{ $user->status == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="deactive" {{ $user->status == 'deactive' ? 'selected' : '' }}>Deactivate</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Wallet Status -->
                            <div class="form-group">
                                <label>Wallet Status</label>
                                <div class="input-group" id="wallet-status">
                                    <select name="wallet_status" class="form-control">
                                        <option value="active" {{ $user->wallet_status == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="deactive" {{ $user->wallet_status == 'deactive' ? 'selected' : '' }}>Deactivate</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Withdrawal Status</label>
                                <div class="input-group" id="withdrawal-status">
                                    <select name="withdrawal_status" class="form-control">
                                        <option value="active" {{ $user->withdrawal_status == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="deactive" {{ $user->withdrawal_status == 'deactive' ? 'selected' : '' }}>Deactivate</option>
                                    </select>
                                </div>
                            </div>
                            @if(Auth::user()->user_type == 1)
                                <!-- User Type -->
                                <div class="form-group">
                                    <label>User Type</label>
                                    <div class="input-group date" id="reservationdatetime" data-target-input="nearest">
                                        <select name="userType" id="" class="form-control">
                                            <!-- Display the current user type in readable format -->
                                            <option value="{{ $user->user_type }}">
                                                @if($user->user_type == 0)
                                                    User
                                                @elseif($user->user_type == 1)
                                                    Admin
                                                @elseif($user->user_type == 2)
                                                    Moderator
                                                @endif
                                            </option>
                                            <!-- Other options for selection -->
                                            <option value="0">User</option>
                                            <option value="1">Admin</option>
                                            <option value="2">Moderator</option>
                                        </select>
                                    </div>
                                </div>
                                <!-- /.form group -->
                            @endif

                            <!--Reference Code -->
                            <div class="form-group">
                                <label>Reference Code</label>
                                <div class="input-group" id="credibility">
                                    <input type="text" name="reference_code" value="{{ $user->reference_code }}" class="form-control"/>
                                </div>
                            </div>
                            <!-- /.form group -->

                            <!--Reference Code -->
                            <div class="form-group">
                                <label>Membership Level</label>
                                <div class="input-group" id="credibility">
                                    <select name="memLevel" class="form-control" required>
                                        @foreach($memberships as $membership)
                                            <option value="{{ $membership->id }}" {{ $user->membership_level_id == $membership->id ? 'selected' : '' }}>
                                                {{ $membership->level_name }}
                                            </option>
                                        @endforeach
                                        @foreach ($memberships as $item)
                                            <option value="{{ $item->id }}">{{ $item->level_name }}</option>
                                            @endforeach
                                    </select>
                                </div>
                            </div>
                            <!-- /.form group -->

              <!-- form Buttons -->
              <div class="form-group">
                        <input type="submit" class="btn btn-danger btn-flat" value="Update Member Data"/>
                        <input type="reset" class="btn btn-default btn-flat" value="Reset"/>
                </div>
                 <!-- /.form buttonss -->
            </div>
        </form>
          <!-- /.card -->

        </div>
        <!-- /.col (right) -->
      </div>
      <!-- /.row -->

    </div>
    <!-- /.container-fluid -->
  </section>
  <!-- /.content -->

@endsection
