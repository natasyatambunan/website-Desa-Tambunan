<x-layout>
  <section id="login" class="py-5" style="min-height: 100vh; background-color: #f8f9fa;">
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;" data-aos="fade-up" data-aos-delay="100">
      <div class="card shadow-lg p-4" style="width: 100%; max-width: 420px;">
        <h3 class="text-center mb-4">Login to Your Account</h3>

        <form action="{{ route('login') }}" method="POST">
          @csrf

          <!-- Email -->
          <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input 
              type="email" 
              class="form-control @error('email') is-invalid @enderror" 
              id="email" 
              name="email" 
              value="{{ old('email') }}" 
              placeholder="Enter email" 
              required
            >
            @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Password -->
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input 
              type="password" 
              class="form-control @error('password') is-invalid @enderror" 
              id="password" 
              name="password" 
              placeholder="Enter password" 
              required
            >
            @error('password')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Remember Me -->
          <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember" name="remember">
            <label class="form-check-label" for="remember">Remember Me</label>
          </div>

          <!-- General Error -->
          @error('failed')
            <div class="alert alert-danger">{{ $message }}</div>
          @enderror

          <!-- Submit -->
          <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
      </div>
    </div>
  </section>
</x-layout>
