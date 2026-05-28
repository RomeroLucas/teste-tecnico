namespace back.Models
{
    public static class FriendshipStatuses
    {
        public const string Pending = "pending";
        public const string Accepted = "accepted";
        public const string Rejected = "rejected";

        public static readonly string[] All = { Pending, Accepted, Rejected };
    }

    public class Friendships
    {
        public int id { get; set; }
        public int requester_id { get; set; }
        public int receiver_id { get; set; }
        public string status { get; set; } = FriendshipStatuses.Pending;
        public DateTime created_at { get; set; }
        public DateTime updated_at { get; set; }
    }

    public class FriendshipDto
    {
        public int requester_id { get; set; }
        public int receiver_id { get; set; }
        public string status { get; set; } = FriendshipStatuses.Pending;
    }
}