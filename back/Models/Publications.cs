namespace back.Models
{
    public class Publications
    {
        public int id { get; set; }
        public int account_id { get; set; }
        public string? content { get; set; } = string.Empty;
        public DateTime created_at { get; set; }
        public DateTime updated_at { get; set; }
    }

    public class CreatePublication
    {
        public int account_id { get; set; }
        public string account_token { get; set; } = string.Empty;
        public string? content { get; set; } = string.Empty;
    }
}   