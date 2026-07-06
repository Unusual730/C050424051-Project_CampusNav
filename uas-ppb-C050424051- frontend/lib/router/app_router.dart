import 'package:go_router/go_router.dart';
import '../presentation/screens/home/home_screen.dart';
import '../presentation/screens/search/search_screen.dart';
import '../presentation/screens/room_detail/room_detail_screen.dart';
import '../presentation/screens/navigation/navigation_screen.dart';
import '../presentation/screens/schedule/schedule_screen.dart';
import '../presentation/screens/admin/admin_login_screen.dart';
import '../presentation/screens/admin/admin_dashboard_screen.dart';
import '../presentation/screens/admin/admin_room_list_screen.dart';
import '../presentation/screens/admin/admin_room_form_screen.dart';
import '../presentation/screens/admin/admin_change_log_screen.dart';

final appRouter = GoRouter(
  initialLocation: '/',
  routes: [
    GoRoute(
      path: '/',
      builder: (context, state) => const HomeScreen(),
    ),
    GoRoute(
      path: '/search',
      builder: (context, state) {
        final query = state.uri.queryParameters['q'] ?? '';
        final gedung = state.uri.queryParameters['gedung'] ?? '';
        return SearchScreen(initialQuery: query, initialGedung: gedung);
      },
    ),
    GoRoute(
      path: '/rooms/:id',
      builder: (context, state) {
        final id = int.parse(state.pathParameters['id']!);
        return RoomDetailScreen(roomId: id);
      },
    ),
    GoRoute(
      path: '/navigation',
      builder: (context, state) {
        final toRoom = int.tryParse(
                state.uri.queryParameters['to_room'] ?? '') ??
            0;
        final roomName = state.uri.queryParameters['room_name'] ?? '';
        final gedung = state.uri.queryParameters['gedung'] ?? '';
        return NavigationScreen(
          toRoomId: toRoom,
          roomName: roomName,
          gedungKode: gedung,
        );
      },
    ),
    GoRoute(
      path: '/schedule/:id',
      builder: (context, state) {
        final id = int.parse(state.pathParameters['id']!);
        final roomName = state.uri.queryParameters['room_name'] ?? '';
        return ScheduleScreen(roomId: id, roomName: roomName);
      },
    ),
    GoRoute(
      path: '/admin/login',
      builder: (context, state) => const AdminLoginScreen(),
    ),
    GoRoute(
      path: '/admin',
      builder: (context, state) => const AdminDashboardScreen(),
    ),
    GoRoute(
      path: '/admin/rooms',
      builder: (context, state) => const AdminRoomListScreen(),
    ),
    GoRoute(
      path: '/admin/rooms/new',
      builder: (context, state) => const AdminRoomFormScreen(),
    ),
    GoRoute(
      path: '/admin/rooms/:id/edit',
      builder: (context, state) {
        final id = int.parse(state.pathParameters['id']!);
        return AdminRoomFormScreen(roomId: id);
      },
    ),
    GoRoute(
      path: '/admin/change-logs',
      builder: (context, state) => const AdminChangeLogScreen(),
    ),
  ],
);
