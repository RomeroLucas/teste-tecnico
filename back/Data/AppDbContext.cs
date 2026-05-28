using Microsoft.EntityFrameworkCore;
using back.Models;

namespace back.Data
{
    public class AppDbContext : DbContext
    {
        public AppDbContext(DbContextOptions<AppDbContext> options) : base(options)
        {
        }

        public DbSet<Account> Accounts { get; set; }
        public DbSet<Friendships> Friendships { get; set; }
        public DbSet<Publications> Publications { get; set; }

        protected override void OnModelCreating(ModelBuilder modelBuilder)
        {
            modelBuilder.Entity<Account>()
                .HasIndex(a => a.id)
                .IsUnique();
            
            modelBuilder.Entity<Friendships>()
                .HasIndex(f => new { f.requester_id, f.receiver_id })
                .IsUnique();

            modelBuilder.Entity<Friendships>()
            .Property(f => f.status)
            .HasDefaultValue("Pending");

            modelBuilder.Entity<Friendships>()
                .Property(f => f.created_at)
                .HasDefaultValueSql("CURRENT_TIMESTAMP")
                .ValueGeneratedOnAdd();

            modelBuilder.Entity<Friendships>()
                .Property(f => f.updated_at)
                .HasDefaultValueSql("CURRENT_TIMESTAMP")
                .ValueGeneratedOnAddOrUpdate();
        }

    }
}