using System.Security.Cryptography;
using Microsoft.AspNetCore.Identity; // contém PasswordHasher<T>

namespace back.Helpers
{
    public static class Crypto
    {
        private static readonly PasswordHasher<object> _passwordHasher = new();

        // Hash de senha 
        public static string Encrypt(string value)
        {
            return _passwordHasher.HashPassword(new object(), value);
        }

        // Validação da senha 
        public static bool ValidatePassword(string password, string hash)
        {
            var result = _passwordHasher.VerifyHashedPassword(new object(), hash, password);
            return result == PasswordVerificationResult.Success;
        }

        // Geração de token + hash 
        public static (string Token, string Hash) GenerateToken()
        {
            // Token aleatório em hex
            var tokenBytes = RandomNumberGenerator.GetBytes(16);
            var token = Convert.ToHexString(tokenBytes).ToLower();

            // Hash do token
            var hash = _passwordHasher.HashPassword(new object(), token);

            return (token, hash);
        }

        // Validação do token 
        public static bool ValidateToken(string token, string hash)
        {
            var result = _passwordHasher.VerifyHashedPassword(new object(), hash, token);
            return result == PasswordVerificationResult.Success;
        }
    }
}