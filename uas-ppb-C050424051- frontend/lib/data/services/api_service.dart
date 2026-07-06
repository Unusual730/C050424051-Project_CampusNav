import 'dart:convert';
import 'package:flutter/foundation.dart';
import 'package:http/http.dart' as http;
import '../../core/constants/api_constants.dart';

const _kTimeout = Duration(seconds: 15);

class ApiService {
  final String? token;

  ApiService({this.token});

  Map<String, String> get _headers {
    final headers = {
      'Accept': 'application/json',
      'Content-Type': 'application/json',
    };
    if (token != null && token!.isNotEmpty) {
      headers['Authorization'] = 'Bearer $token';
    }
    return headers;
  }

  Uri _uri(String path, [Map<String, dynamic>? queryParams]) {
    final uri = Uri.parse('${ApiConstants.baseUrl}$path');
    if (queryParams == null || queryParams.isEmpty) return uri;
    final clean = <String, String>{};
    queryParams.forEach((k, v) {
      if (v != null) clean[k] = v.toString();
    });
    return uri.replace(queryParameters: clean);
  }

  Future<Map<String, dynamic>> get(
    String path, {
    Map<String, dynamic>? queryParams,
  }) async {
    final uri = _uri(path, queryParams);
    debugPrint('[API] GET $uri');
    final response = await http
        .get(uri, headers: _headers)
        .timeout(_kTimeout);
    return _handle(response);
  }

  Future<Map<String, dynamic>> post(
    String path,
    Map<String, dynamic> body,
  ) async {
    final uri = _uri(path);
    debugPrint('[API] POST $uri  body=${jsonEncode(body)}');
    final response = await http
        .post(uri, headers: _headers, body: jsonEncode(body))
        .timeout(_kTimeout);
    return _handle(response);
  }

  Future<Map<String, dynamic>> put(
    String path,
    Map<String, dynamic> body,
  ) async {
    final uri = _uri(path);
    debugPrint('[API] PUT $uri');
    final response = await http
        .put(uri, headers: _headers, body: jsonEncode(body))
        .timeout(_kTimeout);
    return _handle(response);
  }

  Future<Map<String, dynamic>> patch(
    String path,
    Map<String, dynamic> body,
  ) async {
    final uri = _uri(path);
    debugPrint('[API] PATCH $uri');
    final response = await http
        .patch(uri, headers: _headers, body: jsonEncode(body))
        .timeout(_kTimeout);
    return _handle(response);
  }

  Future<Map<String, dynamic>> delete(String path) async {
    final uri = _uri(path);
    debugPrint('[API] DELETE $uri');
    final response =
        await http.delete(uri, headers: _headers).timeout(_kTimeout);
    return _handle(response);
  }

  Map<String, dynamic> _handle(http.Response response) {
    final bodyStr = utf8.decode(response.bodyBytes);
    debugPrint('[API] ${response.statusCode} ${response.request?.url}');
    debugPrint('[API] response: ${bodyStr.length > 500 ? '${bodyStr.substring(0, 500)}...' : bodyStr}');

    final body = jsonDecode(bodyStr);
    if (response.statusCode >= 200 && response.statusCode < 300) {
      return body as Map<String, dynamic>;
    }
    final message = (body as Map<String, dynamic>)['message'] ??
        'Terjadi kesalahan (${response.statusCode})';
    throw ApiException(message.toString(), response.statusCode);
  }
}

class ApiException implements Exception {
  final String message;
  final int statusCode;
  ApiException(this.message, this.statusCode);

  @override
  String toString() => message;
}
