namespace back.Models
{
    public class Account
    {
        public int id { get; set; }
        public string? token { get; set; }
        public string? email { get; set; }
        public string password { get; set; } = string.Empty;
        public string? name { get; set; }
        public DateTime? created_at { get; set; }
        public DateTime? updated_at { get; set; }
    }

    public class CreateAccount
    {
        public string email { get; set; } = string.Empty;
        public string password { get; set; } = string.Empty;
        public string name { get; set; } = string.Empty;
    }

    public class Login
    {
        public string email { get; set; } = string.Empty;
        public string password { get; set; } = string.Empty;
    }
}