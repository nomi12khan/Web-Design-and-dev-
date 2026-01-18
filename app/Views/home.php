<style>
  .hero-gradient{background: linear-gradient(135deg,#6dd5fa 0%,#9b72ff 100%); color: #fff;}
  .card-rounded{border-radius:1rem}
</style>

<section class="hero-gradient py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-7 text-white">
        <h1 class="display-4 fw-bold">Student Manager</h1>
        <p class="lead text-white-50">Manage students quickly with a modern, responsive UI — create, view, edit and delete student records effortlessly.</p>
        <div class="mt-4">
          <a href="/students/create" class="btn btn-dark btn-lg me-2 shadow">Create Page</a>
          <a href="/students" class="btn btn-outline-light btn-lg shadow-sm">All Students</a>
        </div>
      </div>

      <div class="col-md-5">
        <div class="card card-rounded shadow-lg p-3">
          <div class="card-body">
            <h5 class="card-title mb-3">Create Page</h5>
            <form method="post" action="/students/store">
              <?= csrf_field() ?>
              <div class="mb-2">
                <input name="name" class="form-control form-control-sm" placeholder="Name">
              </div>
              <div class="mb-2">
                <input name="email" type="email" class="form-control form-control-sm" placeholder="Email">
              </div>
              <div class="row mb-2">
                <div class="col-6">
                  <input name="age" type="number" class="form-control form-control-sm" placeholder="Age">
                </div>
                <div class="col-6">
                  <input name="department" class="form-control form-control-sm" placeholder="Department">
                </div>
              </div>
              <div class="mb-3">
                <input name="enrollment_date" type="date" class="form-control form-control-sm">
              </div>
              <div class="d-flex justify-content-end">
                <button class="btn btn-primary btn-sm">Save</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
