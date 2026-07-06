import 'package:flutter/material.dart';
import 'package:flutter_svg/flutter_svg.dart';
import '../../../../data/models/navigation_route_model.dart';
import '../../../../core/constants/app_colors.dart';

class SvgFloorMap extends StatelessWidget {
  final String svgContent;
  final List<RouteCoordinateModel> routeCoords;
  final int currentFloorId;

  const SvgFloorMap({
    super.key,
    required this.svgContent,
    required this.routeCoords,
    required this.currentFloorId,
  });

  List<RouteCoordinateModel> get _floorCoords =>
      routeCoords.where((c) => c.floorId == currentFloorId).toList();

  @override
  Widget build(BuildContext context) {
    return InteractiveViewer(
      minScale: 0.5,
      maxScale: 4.0,
      child: LayoutBuilder(
        builder: (_, constraints) {
          return Stack(
            children: [
              SvgPicture.string(
                svgContent,
                fit: BoxFit.contain,
                width: constraints.maxWidth,
              ),
              if (_floorCoords.isNotEmpty)
                Positioned.fill(
                  child: CustomPaint(
                    painter: _RoutePainter(
                      coords: _floorCoords,
                      svgWidth: 800,
                      svgHeight: 500,
                    ),
                  ),
                ),
            ],
          );
        },
      ),
    );
  }
}

class _RoutePainter extends CustomPainter {
  final List<RouteCoordinateModel> coords;
  final double svgWidth;
  final double svgHeight;

  _RoutePainter({
    required this.coords,
    required this.svgWidth,
    required this.svgHeight,
  });

  @override
  void paint(Canvas canvas, Size size) {
    if (coords.isEmpty) return;

    final scaleX = size.width / svgWidth;
    final scaleY = size.height / svgHeight;

    final linePaint = Paint()
      ..color = AppColors.primary.withAlpha(200)
      ..strokeWidth = 3.5
      ..style = PaintingStyle.stroke
      ..strokeCap = StrokeCap.round
      ..strokeJoin = StrokeJoin.round;

    final dotPaint = Paint()
      ..color = AppColors.primary
      ..style = PaintingStyle.fill;

    final startPaint = Paint()
      ..color = Colors.green
      ..style = PaintingStyle.fill;

    final endPaint = Paint()
      ..color = Colors.red
      ..style = PaintingStyle.fill;

    // Draw path
    final path = Path();
    for (int i = 0; i < coords.length; i++) {
      final x = coords[i].x * scaleX;
      final y = coords[i].y * scaleY;
      if (i == 0) {
        path.moveTo(x, y);
      } else {
        path.lineTo(x, y);
      }
    }
    canvas.drawPath(path, linePaint);

    // Draw dots on each node
    for (int i = 0; i < coords.length; i++) {
      final x = coords[i].x * scaleX;
      final y = coords[i].y * scaleY;
      if (i == 0) {
        canvas.drawCircle(Offset(x, y), 8, startPaint);
        canvas.drawCircle(Offset(x, y), 4, Paint()..color = Colors.white);
      } else if (i == coords.length - 1) {
        canvas.drawCircle(Offset(x, y), 10, endPaint);
        canvas.drawCircle(Offset(x, y), 5, Paint()..color = Colors.white);
      } else {
        canvas.drawCircle(Offset(x, y), 5, dotPaint);
      }
    }
  }

  @override
  bool shouldRepaint(_RoutePainter old) =>
      old.coords != coords ||
      old.svgWidth != svgWidth ||
      old.svgHeight != svgHeight;
}
