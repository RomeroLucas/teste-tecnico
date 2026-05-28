using Microsoft.AspNetCore.Mvc;
using Microsoft.EntityFrameworkCore;
using back.Data;
using back.Models;
using back.Helpers;

namespace back.Controllers
{
    [ApiController]
    [Route("api/private/[controller]")]
    public class FriendshipController : ControllerBase
    {
        private readonly AppDbContext _context;
        private readonly ILogger<FriendshipController> _logger;

        public FriendshipController(AppDbContext context, ILogger<FriendshipController> logger)
        {
            _context = context;
            _logger = logger;
        }

        [HttpGet()]
        [Route("/api/public/friendships")]
        public async Task<IActionResult> GetAll()
        {
            try
            {
                var friendships = await _context.Friendships.ToListAsync();
                return Ok(new ApiResponse<List<Friendships>>
                {
                    Success = true,
                    Message = "Friendships found",
                    Data = friendships
                }); 
            } catch (Exception ex)
            {
                return StatusCode(500, new ApiResponse<object>
                {
                    Success = false,
                    Message = ex.Message
                });
            }
        }

        [HttpGet("{id}")]
        public async Task<IActionResult> GetById(int id)
        {
            try
            {
                var friendships = await _context.Friendships
                    .Where(f => f.requester_id == id || f.receiver_id == id)
                    .ToListAsync();

                return Ok(new ApiResponse<List<Friendships>>
                {
                    Success = true,
                    Message = "Friendships found",
                    Data = friendships
                });
            }
            catch (Exception ex)
            {
                return StatusCode(500, new ApiResponse<object>
                {
                    Success = false,
                    Message = ex.Message
                });
            }
        }

        [HttpPost]
        public async Task<IActionResult> Post([FromBody] FriendshipDto friendship)
        {
            try
            {
                var friendshipToCreate = new Friendships
                {
                    receiver_id = friendship.receiver_id,
                    requester_id = friendship.requester_id,
                };
                _context.Friendships.Add(friendshipToCreate);
                _context.SaveChanges();
                return Ok(new ApiResponse<Friendships>
                {
                    Success = true,
                    Message = "Friendship created",
                    Data = friendshipToCreate
                });

            } catch (Exception ex)
            {
                return StatusCode(500, new ApiResponse<object>
                {
                    Success = false,
                    Message = ex.InnerException?.Message ?? ex.Message
                });
            }
        }

        [HttpPut("{id}")]
        public async Task<IActionResult> Put(int id, [FromBody] FriendshipDto payload)
        {
            try
            {
                var friendshipToUpdate = _context.Friendships
                    .Where(f => f.id != id)
                    .FirstOrDefault();

                if (friendshipToUpdate == null)
                {
                    return NotFound(new ApiResponse<object>
                    {
                        Success = false,
                        Message = "Friendship not found"
                    });
                }

                friendshipToUpdate.status = payload.status;
                _context.SaveChanges();

                return Ok(new ApiResponse<Friendships>
                {
                    Success = true,
                    Message = "Friendship updated",
                    Data = friendshipToUpdate
                });
            }
            catch (Exception ex)
            {
                return StatusCode(500, new ApiResponse<object>
                {
                    Success = false,
                    Message = ex.InnerException?.Message ?? ex.Message
                });
            }
        }
    }
}