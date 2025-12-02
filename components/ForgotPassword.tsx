import { useState } from 'react';
import { Button } from './ui/button';
import { Input } from './ui/input';
import { Mail, ArrowLeft, CheckCircle, MapPin, Home, Briefcase, Key } from 'lucide-react';
import { Label } from './ui/label';

interface ForgotPasswordProps {
  onBackToLogin: () => void;
}

export function ForgotPassword({ onBackToLogin }: ForgotPasswordProps) {
  const [email, setEmail] = useState('');
  const [error, setError] = useState('');
  const [isSubmitted, setIsSubmitted] = useState(false);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    
    if (!email) {
      setError('Email is required');
      return;
    }
    
    if (!/\S+@\S+\.\S+/.test(email)) {
      setError('Email is invalid');
      return;
    }

    // Simulate sending reset email
    console.log('Password reset email sent to:', email);
    setIsSubmitted(true);
  };

  return (
    <div className="min-h-screen relative overflow-hidden bg-gradient-to-br from-emerald-500 via-teal-500 to-yellow-400 flex items-center justify-center p-4">
      {/* Decorative Background Icons */}
      <div className="absolute top-20 left-20 w-16 h-16 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center animate-float">
        <MapPin className="w-8 h-8 text-white/70" />
      </div>
      
      <div className="absolute top-24 right-20 w-20 h-20 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center animate-float-delay-1">
        <Home className="w-10 h-10 text-white/70" />
      </div>
      
      <div className="absolute bottom-40 left-32 w-16 h-16 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center animate-float-delay-2">
        <Briefcase className="w-8 h-8 text-white/70" />
      </div>
      
      <div className="absolute bottom-1/3 right-32 w-20 h-20 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center animate-float-delay-3">
        <Key className="w-10 h-10 text-white/70" />
      </div>

      {/* Forgot Password Card */}
      <div className="w-full max-w-md">
        {/* Header */}
        <div className="text-center mb-8">
          <h1 className="text-4xl text-white mb-2">
            BoardingHouse<span className="font-light">Finder</span>
          </h1>
          <p className="text-white/90 text-sm">Reset your password</p>
        </div>

        {/* Form Card */}
        <div className="bg-white rounded-3xl shadow-2xl p-8">
          <Button
            variant="ghost"
            onClick={onBackToLogin}
            className="mb-4 gap-2 text-teal-600 hover:text-teal-700"
          >
            <ArrowLeft className="w-4 h-4" />
            Back to Login
          </Button>

          {!isSubmitted ? (
            <>
              <div className="text-center mb-6">
                <div className="w-16 h-16 bg-teal-100 rounded-full flex items-center justify-center mx-auto mb-4">
                  <Mail className="w-8 h-8 text-teal-600" />
                </div>
                <h3 className="text-gray-800 mb-2">Forgot Password?</h3>
                <p className="text-sm text-gray-600">
                  Enter your email address and we'll send you a link to reset your password.
                </p>
              </div>

              <form onSubmit={handleSubmit} className="space-y-6">
                <div className="space-y-2">
                  <Label>Email Address</Label>
                  <div className="relative">
                    <Mail className="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" />
                    <Input
                      type="email"
                      placeholder="your@email.com"
                      value={email}
                      onChange={(e) => {
                        setEmail(e.target.value);
                        setError('');
                      }}
                      className={`pl-12 pr-4 py-6 rounded-xl border-2 ${
                        error ? 'border-red-300' : 'border-gray-200'
                      } focus:border-teal-500`}
                    />
                  </div>
                  {error && (
                    <p className="text-red-500 text-xs ml-1">{error}</p>
                  )}
                </div>

                <Button
                  type="submit"
                  className="w-full bg-teal-600 hover:bg-teal-700 text-white py-6 rounded-xl"
                >
                  Send Reset Link
                </Button>
              </form>
            </>
          ) : (
            <div className="text-center py-8">
              <div className="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <CheckCircle className="w-8 h-8 text-green-600" />
              </div>
              <h3 className="text-gray-800 mb-2">Check Your Email</h3>
              <p className="text-sm text-gray-600 mb-6">
                We've sent a password reset link to <strong>{email}</strong>
              </p>
              <Button
                onClick={onBackToLogin}
                className="bg-teal-600 hover:bg-teal-700 text-white"
              >
                Return to Login
              </Button>
            </div>
          )}
        </div>
      </div>
    </div>
  );
}
